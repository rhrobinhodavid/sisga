<?php

namespace App\Exports;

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

class SeriesProxPalparParto implements FromView, ShouldQueue
{
    use Exportable;
   
    public function __construct($nombrefinca,$palpacionPostParto,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta){
        
        $this->nombrefinca = $nombrefinca;
        $this->palpacionPostParto = $palpacionPostParto;
        $this->fechadereporte = $fechadereporte;
        $this->cantregistro = $cantregistro;
        $this->rangofechadesde = $rangofechadesde;
        $this->rangofechahasta = $rangofechahasta;   
    }

    public function view(): View
    {
        return view('reports.xls.palpacion_postparto', [
            'palpacionPostParto'    => $this->palpacionPostParto,
            'nombrefinca'             => $this->nombrefinca,
            'fechadereporte'          => $this->fechadereporte,
            'cantregistro'            => $this->cantregistro,
            'rangofechadesde'         => $this->rangofechadesde,
            'rangofechahasta'         => $this->rangofechahasta,
            ]);
    }

     /*
    # Permite mostrar los logos de los repotes
    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path($this->logoFinca));
        $drawing->setHeight(60);
        $drawing->setCoordinates('A1');

        $drawing2 = new Drawing();
        $drawing2->setName('Other image');
        $drawing2->setDescription('This is a second image');
        $drawing2->setPath(public_path($this->logoSistema));
        $drawing2->setHeight(80);
        $drawing2->setCoordinates('N1');

        return [$drawing, $drawing2];
    }
    */
    
}
