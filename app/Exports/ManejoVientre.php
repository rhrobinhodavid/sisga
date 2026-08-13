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


class ManejoVientre implements FromView, ShouldQueue, WithDrawings
{
    
    use Exportable;

    
    public function __construct($finca,$mvmadres,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$serieHijoActivo,$r_status,$r_serie, $r_tipo, $r_lote,$r_tgdesde,$r_tghasta,$r_nroparto,$r_ida, $r_orden, $formato,$logoFinca,$logoSistema, $r_operador){
        
        $this->finca        = $finca;
        $this->mvmadres     = $mvmadres;
        $this->serieHijoActivo  =$serieHijoActivo;
        $this->fechadereporte   = $fechadereporte;
        $this->cantregistro     = $cantregistro;
        $this->rangofechadesde  = $rangofechadesde;
        $this->rangofechahasta  = $rangofechahasta; 

        $this->r_status     = $r_status; 
        $this->r_serie      = $r_serie; 
        $this->r_tipo  = $r_tipo; 
        $this->r_lote  = $r_lote; 
        $this->r_tgdesde  = $r_tgdesde; 
        $this->r_tghasta  = $r_tghasta; 

        $this->r_nroparto  = $r_nroparto; 
        $this->r_ida  = $r_ida; 
        $this->r_orden  = $r_orden; 
        $this->formato  = $formato; 
        $this->logoFinca  = $logoFinca; 
        $this->logoSistema  = $logoSistema; 
        $this->r_operador  = $r_operador; 
           
    }

    public function view(): View
    {
        
        return view('reports.xls.manejo_vientre', [
            'mvmadres'          => $this->mvmadres,
            'finca'       => $this->finca,
            'fechadereporte'    => $this->fechadereporte,
            'cantregistro'      => $this->cantregistro,
            'rangofechadesde'   => $this->rangofechadesde,
            'rangofechahasta'   => $this->rangofechahasta,
            'serieHijoActivo'   => $this->serieHijoActivo,


            'r_status'          => $this->r_status,
            'r_serie'           => $this->r_serie,
            'r_tipo'            => $this->r_tipo,
            'r_lote'            => $this->r_lote,
            'r_tgdesde'         => $this->r_tgdesde,
            'r_tghasta'         => $this->r_tghasta,
            
            'r_nroparto'        => $this->r_nroparto,
            'r_ida'             => $this->r_ida,
            'r_orden'           => $this->r_orden,
            'formato'           => $this->formato,
            'logoFinca'         => $this->logoFinca,
            'logoSistema'       => $this->logoSistema,
            'r_operador'        => $this->r_operador,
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
