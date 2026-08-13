<?php

namespace App\Exports;

use App\Models\sglecas;
use Maatwebsite\Excel\Concerns\FromCollection;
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

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithDrawings;

use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Facades\Storage;

use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;

class AnaliticoProduccionExport implements FromView, ShouldQueue, WithDrawings
{
    

    use Exportable;

    public function __construct($fechadereporte,$finca,$prodLactea,$prodLacteaGrup,$produccionIdeal,$rankingProduccion,$r_serie,$r_orden,$r_fadesde,$r_fahasta,$r_ordenType,$formato,$logoFinca,$logoSistema,$cantregistro){

        $this->fechadereporte   = $fechadereporte;
        $this->finca            = $finca;
        $this->prodLactea       = $prodLactea;
        $this->prodLacteaGrup   = $prodLacteaGrup;
        $this->produccionIdeal  = $produccionIdeal;
        $this->rankingProduccion    = $rankingProduccion;
        $this->r_serie              = $r_serie;
        $this->r_orden              = $r_orden;
        $this->r_fadesde            = $r_fadesde;
        $this->r_fahasta            = $r_fahasta;
        $this->r_ordenType          = $r_ordenType;
        $this->formato              = $formato;
        $this->logoFinca            = $logoFinca;
        $this->logoSistema          = $logoSistema;
        $this->cantregistro         = $cantregistro;
      
    }

    public function view(): View
    {
        
        return view('reports.xls.analitico_produccion', [
           
                'fechadereporte'    => $this->fechadereporte,
                'finca'             => $this->finca,   
                'prodLactea'        => $this->prodLactea,
                'prodLacteaGrup'    => $this->prodLacteaGrup, 
                'produccionIdeal'   => $this->produccionIdeal,
                'rankingProduccion' => $this->rankingProduccion,
                'r_serie'           => $this->r_serie,
                'r_orden'           => $this->r_orden,  
                'r_fadesde'         => $this->r_fadesde,
                'r_fahasta'         => $this->r_fahasta,
                'r_ordenType'       => $this->r_ordenType,
                'formato'           => $this->formato,  
                'logoFinca'         => $this->logoFinca, 
                'logoSistema'       => $this->logoSistema,  
                'cantregistro'      => $this->cantregistro, 
            
        ]);

    }



    # Permite mostrar los logos de los repotes en produccion
    /* 
    public function drawings()
    {
     

        # Imagen 1  
        if (!$imageResource = @imagecreatefromstring(file_get_contents(asset($this->logoFinca)))) {
            throw new \Exception('The image URL cannot be converted into an image resource.');
        }
        
      
        $drawing = new MemoryDrawing();
         
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        
        $drawing->setImageResource($imageResource);
        
        $drawing->setHeight(60);
        $drawing->setCoordinates('A1');
        
          
        # Imagen 2
        if (!$imageResource1 = @imagecreatefromstring(file_get_contents(asset($this->logoSistema)))) {
            throw new \Exception('The image URL cannot be converted into an image resource.');
        }
       
        $drawing2 = new MemoryDrawing();
        
        $drawing2->setName('Other image');
        $drawing2->setDescription('This is a second image');
       
        $drawing2->setImageResource($imageResource1);
        
        $drawing2->setHeight(80);
        $drawing2->setCoordinates('N1');

        return [$drawing, $drawing2];
    }
    */
    
    # Para mostrar los logos de los reportes en local
    
    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo Finca');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path().$this->logoFinca);
        $drawing->setHeight(60);
        $drawing->setCoordinates('A1');

        $drawing2 = new Drawing();
        $drawing2->setName('Logo Sisga');
        $drawing2->setDescription('This is a second image');
        $drawing2->setPath(public_path().$this->logoSistema);
        $drawing2->setHeight(80);
        $drawing2->setCoordinates('N1');

        return [$drawing,$drawing2];
    }
    
    

}
