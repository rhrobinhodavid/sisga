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

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithDrawings;

use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Facades\Storage;

use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;

class CatalogoPajuela implements FromView, ShouldQueue, WithDrawings
{
   
   use Exportable;
   

    public function __construct($finca,$pajuela,$fechadereporte,$cantregistro,$sumCant, $sumEntrada,  $sumSalida, $r_serie,$r_desde,$r_hasta, $r_raza, $r_obser, $r_orden, $formato, $tipe, $logoFinca,$logoSistema, $raza, $r_ordertype, $r_sexada, $dispPorRaza){

        
        
        $this->finca        = $finca;
        $this->pajuela      = $pajuela;
        $this->fechadereporte   = $fechadereporte;
        $this->cantregistro     = $cantregistro;
        $this->sumCant      = $sumCant;
        $this->sumEntrada   = $sumEntrada; 
        $this->sumSalida    = $sumSalida;
        $this->r_serie  = $r_serie;
        $this->r_desde  = $r_desde;
        $this->r_hasta  = $r_hasta;
        $this->r_raza   = $r_raza;
        $this->r_obser  = $r_obser;
        $this->r_orden  = $r_orden;
        $this->formato  = $formato;
        $this->tipe     = $tipe;
        $this->logoFinca    = $logoFinca;
        $this->logoSistema  = $logoSistema;
        $this->raza         = $raza;
        $this->r_ordertype         = $r_ordertype;
        $this->r_sexada               = $r_sexada;
        $this->dispPorRaza          = $dispPorRaza;

    }

    public function view(): View
    {
        return view('reports.xls.catalogo_pajuela', [
            'pajuela'           => $this->pajuela,
            'finca'             => $this->finca,
            'fechadereporte'    => $this->fechadereporte,
            'cantregistro'      => $this->cantregistro,
           
            'sumCant'       => $this->sumCant,
            'sumEntrada'    => $this->sumEntrada,
            'sumSalida'     => $this->sumSalida,

            'r_serie'       => $this->r_serie,
            'r_desde'       => $this->r_desde,
            'r_hasta'       => $this->r_hasta,
            'r_raza'        => $this->r_raza,
            'r_obser'       => $this->r_obser,

            'r_orden'       => $this->r_orden,
            'formato'       => $this->formato,
            'tipe'          => $this->tipe,
            'logoFinca'     => $this->logoFinca,
            'logoSistema'   => $this->logoSistema,
            'raza'          => $this->raza,
            'r_ordertype'   => $this->r_ordertype,
            'r_sexada'        => $this->r_sexada,
            'dispPorRaza'   => $this->dispPorRaza,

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
