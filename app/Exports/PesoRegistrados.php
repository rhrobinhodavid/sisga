<?php

namespace App\Exports; 

//use Maatwebsite\Excel\Concerns\FromCollection;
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


class PesoRegistrados implements FromView, ShouldQueue, WithDrawings
{
    use Exportable;
    
    public function __construct($finca,$pesoreport,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$prompeso, $prompgdp,$prompPgan,$promDifDia,$r_serie,$r_fpdesde,$r_fphasta,$r_tipe,$r_tipo,$r_orden,$formato,$logoFinca,$logoSistema, $tipologia, $pesoPormM, $pesoPormH, $pesoPormMD, $pesoPormHD,$r_ordenType){
        
        $this->finca        = $finca;
        $this->pesoreport   = $pesoreport;
        $this->fechadereporte   = $fechadereporte;
        $this->cantregistro     = $cantregistro;
        $this->rangofechadesde  = $rangofechadesde;
        $this->rangofechahasta  = $rangofechahasta;
        $this->prompeso         = $prompeso; 
        $this->prompgdp         = $prompgdp;
        $this->prompPgan        = $prompPgan;
        $this->promDifDia       = $promDifDia; 

        $this->r_serie          = $r_serie;
        $this->r_fpdesde        = $r_fpdesde; 
        $this->r_fphasta        = $r_fphasta;
        $this->r_tipe           = $r_tipe; 
        $this->r_tipo           = $r_tipo;
        $this->r_orden          = $r_orden; 
        $this->formato          = $formato;
        $this->logoFinca        = $logoFinca; 
        $this->logoSistema      = $logoSistema;
        $this->tipologia      = $tipologia;

        $this->pesoPormM      = $pesoPormM;
        $this->pesoPormH      = $pesoPormH;
        $this->pesoPormMD      = $pesoPormMD;
        $this->pesoPormHD      = $pesoPormHD;
        
        $this->r_ordenType      = $r_ordenType;
         
    }

    public function view(): View
    {
        
        return view('reports.xls.peso_registrados', [
            'pesoreport'        => $this->pesoreport,
            'finca'             => $this->finca,
            'fechadereporte'    => $this->fechadereporte,
            'cantregistro'      => $this->cantregistro,
            'rangofechadesde'   => $this->rangofechadesde,
            'rangofechahasta'   => $this->rangofechahasta,
            'prompeso'          => $this->prompeso,
            'prompgdp'          => $this->prompgdp,
            'prompPgan'         => $this->prompPgan,
            'promDifDia'        => $this->promDifDia,

            'r_serie'           => $this->r_serie,
            'r_fpdesde'         => $this->r_fpdesde,
            'r_fphasta'         => $this->r_fphasta,
            'r_tipe'            => $this->r_tipe,
            'r_tipo'            => $this->r_tipo,
            'r_orden'           => $this->r_orden,
            'formato'           => $this->formato,
            'logoFinca'         => $this->logoFinca,
            'logoSistema'       => $this->logoSistema,
            'tipologia'         => $this->tipologia,

            'pesoPormM'         => $this->pesoPormM,
            'pesoPormH'         => $this->pesoPormH,
            'pesoPormMD'        => $this->pesoPormMD,
            'pesoPormHD'        => $this->pesoPormHD,

            'r_ordenType'       => $this->r_ordenType,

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
           
        #$drawing = new Drawing(); #solo para local;
        
        $drawing = new MemoryDrawing();
         
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        #$drawing->setPath(public_path().$this->logoFinca); #solo para local
        
        $drawing->setImageResource($imageResource);
        
        $drawing->setHeight(60);
        $drawing->setCoordinates('A1');
        
        
        
        # Imagen 2
        
        if (!$imageResource1 = @imagecreatefromstring(file_get_contents(asset($this->logoSistema)))) {
            throw new \Exception('The image URL cannot be converted into an image resource.');
        }
        
        #$drawing2 = new Drawing(); #Solo para local
        $drawing2 = new MemoryDrawing();
        
        $drawing2->setName('Other image');
        $drawing2->setDescription('This is a second image');
        #$drawing2->setPath(public_path().$this->logoSistema); #Solo para Local
        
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
