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
use App\TrasladoPaju;
use Maatwebsite\Excel\Concerns\FromCollection;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithDrawings;

use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Facades\Storage;

use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;


class HistPajula implements FromView, ShouldQueue, WithDrawings
{

    use Exportable;


    public function __construct($finca,$salidaPajuela,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta, $r_serie,$r_fadesde,$r_fahasta,$r_destino, $r_obser, $r_orden, $formato, $logoFinca, $logoSistema, $contSalPaju, $total, $r_ordertype){
        
        $this->finca       = $finca;
        $this->salidaPajuela     = $salidaPajuela;
        $this->fechadereporte       = $fechadereporte;
        $this->cantregistro         = $cantregistro;
        $this->rangofechadesde  = $rangofechadesde;
        $this->rangofechahasta  = $rangofechahasta;
        $this->r_serie    = $r_serie;
        $this->r_fadesde  = $r_fadesde;
        $this->r_fahasta  = $r_fahasta;
        $this->r_destino  = $r_destino;
        $this->r_obser  = $r_obser;
        $this->r_orden  = $r_orden;
        $this->formato  = $formato;
        $this->logoFinca    = $logoFinca;
        $this->logoSistema  = $logoSistema;
        $this->total  = $total;
        $this->contSalPaju  = $contSalPaju;
        $this->r_ordertype  = $r_ordertype;
         
    }

    public function view(): View
    {
        
        return view('reports.xls.salida', [
            'salidaPajuela'     => $this->salidaPajuela,
            'finca'       => $this->finca,
            'fechadereporte'    => $this->fechadereporte,
            'cantregistro'      => $this->cantregistro,
            'rangofechadesde'   => $this->rangofechadesde,
            'rangofechahasta'   => $this->rangofechahasta,
            'r_serie'       => $this->r_serie,
            'r_fadesde'     => $this->r_fadesde,
            'r_fahasta'     => $this->r_fahasta,
            'r_destino'     => $this->r_destino,
            'r_obser'       => $this->r_obser,
            'r_orden'       => $this->r_orden,
            'formato'       => $this->formato,
            'logoFinca'     => $this->logoFinca,
            'logoSistema'   => $this->logoSistema,
            'total'         => $this->total,
            'contSalPaju'   => $this->contSalPaju,
            'r_ordertype'   => $this->r_ordertype,
        ]);
    }

     # Permite mostrar los logos de los repotes
    /*
    public function drawings()
    {
     
        # Imagen 1  
        if (!$imageResource = @imagecreatefromstring(file_get_contents(asset($this->logoFinca)))) {
            throw new \Exception('The image URL cannot be converted into an image resource.');
        }
        
        # $drawing = new Drawing() solo para local;
        
        $drawing = new MemoryDrawing();
         
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        # $drawing->setPath(public_path().$this->logoFinca); solo para local
        
        $drawing->setImageResource($imageResource);
        
        $drawing->setHeight(60);
        $drawing->setCoordinates('A1');
        
        
        
        # Imagen 2
        if (!$imageResource1 = @imagecreatefromstring(file_get_contents(asset($this->logoSistema)))) {
            throw new \Exception('The image URL cannot be converted into an image resource.');
        }

        #$drawing2 = new Drawing(); Solo para local
        $drawing2 = new MemoryDrawing();
        
        $drawing2->setName('Other image');
        $drawing2->setDescription('This is a second image');
        #$drawing2->setPath(public_path()..$this->logoSistema); Solo para Local
        
        $drawing2->setImageResource($imageResource1);
        
        $drawing2->setHeight(80);
        $drawing2->setCoordinates('N1');

        return [$drawing, $drawing2];
    }
    */
     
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
    
}
