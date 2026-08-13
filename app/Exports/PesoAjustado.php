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


class PesoAjustado implements FromView, ShouldQueue, WithDrawings
{
    use Exportable;
   
    public function __construct($finca,$ajust,$fechadereporte,$cantregistro,$promPesoDestete,$promPa1,$promPa2,$promPa3,$promPa4,$r_desde,$r_hasta, $r_orden,$formato,$logoFinca, $logoSistema, $r_sexo, $gdpMax, $gdpMed, $gdpMin, $clasSerie, $r_serie, $r_tipo, $r_ordenType, $pesosDestetes, $pesosNoDestetes){
        
        $this->finca            = $finca;
        $this->ajust            = $ajust;
        $this->fechadereporte   = $fechadereporte;
        $this->cantregistro     = $cantregistro;
        $this->promPesoDestete  = $promPesoDestete;
        $this->promPa1          = $promPa1;  
        $this->promPa2          = $promPa2;  
        $this->promPa3          = $promPa3;  
        $this->promPa4          = $promPa4;  
        $this->r_desde          = $r_desde;  
        $this->r_hasta          = $r_hasta;  
        $this->r_orden          = $r_orden; 
        $this->formato          = $formato;   
        $this->logoFinca        = $logoFinca;  
        $this->logoSistema      = $logoSistema;  
        $this->r_sexo           = $r_sexo;  

        $this->gdpMax           = $gdpMax;  
        $this->gdpMed           = $gdpMed;  
        $this->gdpMin           = $gdpMin;  
        $this->clasSerie        = $clasSerie;  

        $this->r_serie          = $r_serie;  
        $this->r_tipo           = $r_tipo;
        $this->r_ordenType      = $r_ordenType;  

        $this->pesosDestetes    = $pesosDestetes;  
        $this->pesosNoDestetes  = $pesosNoDestetes;  


    }

    public function view(): View
    {
        return view('reports.xls.pesoajustado', [
            'ajust'                => $this->ajust,
            'finca'                => $this->finca,
            'fechadereporte'       => $this->fechadereporte,
            'cantregistro'         => $this->cantregistro,
            'promPesoDestete'      => $this->promPesoDestete,
            'promPa1'              => $this->promPa1,
            'promPa2'              => $this->promPa2,
            'promPa3'              => $this->promPa3,
            'promPa4'              => $this->promPa4,   

            'r_desde'              => $this->r_desde,   
            'r_hasta'              => $this->r_hasta,   
            'r_orden'              => $this->r_orden,
            'formato'              => $this->formato,   
            'logoFinca'            => $this->logoFinca, 
            'logoSistema'          => $this->logoSistema,  
            'r_sexo'               => $this->r_sexo,

            'gdpMax'               => $this->gdpMax,
            'gdpMed'               => $this->gdpMed,
            'gdpMin'               => $this->gdpMin,
            'clasSerie'            => $this->clasSerie,

            'r_serie'               => $this->r_serie,
            'r_tipo'                => $this->r_tipo,  

            'r_ordenType'           => $this->r_ordenType, 
            'pesosDestetes'         => $this->pesosDestetes, 
            'pesosNoDestetes'       => $this->pesosNoDestetes, 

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
