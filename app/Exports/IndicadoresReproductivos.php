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

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithDrawings;

use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Facades\Storage;

use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;


class IndicadoresReproductivos implements FromView, ShouldQueue, WithDrawings
{
    use Exportable;
    
    public function __construct($finca,$fechadereporte, $r_yearscontable,$r_years,$tasaPrenezFinca, $vientresServidas,$tasaServicio, $nroPartos, $promIEP, $vientresPrenYears, $promIDA,$tasaAborto, $servicioPrenez, $tasaPrePrimerServ, $tasaPerdidasPrenatal, $prenezTipo, $totalNacYears, $hemNacYears, $macNacYears, $hemDestetadas, $macDestetados, $totalDestete, $percentDesteteHem, $percentDesteteMac, $percentTotalDestete, $lecas, $vientresLactancia, $promProdccVientre, $promProdccAM, $promProdccPM, $lecrs, $prodAM, $prodPM, $prodTotalYear, $diasdelactancia, $indiceLech, $tasaPartosFinca ,$formato,$logoFinca,$logoSistema){
        
        $this->finca            = $finca;
        $this->fechadereporte   = $fechadereporte;
       
        $this->r_yearscontable   = $r_yearscontable;
        $this->r_years           = $r_years;
        $this->tasaPrenezFinca   = $tasaPrenezFinca;
        $this->vientresServidas  = $vientresServidas;

        $this->tasaServicio      = $tasaServicio;
        $this->nroPartos         = $nroPartos;
        $this->promIEP           = $promIEP;
        $this->vientresPrenYears = $vientresPrenYears;

        $this->promIDA           = $promIDA;
        $this->tasaAborto        = $tasaAborto;
        $this->servicioPrenez    = $servicioPrenez;
        $this->tasaPrePrimerServ = $tasaPrePrimerServ;


        $this->tasaPerdidasPrenatal = $tasaPerdidasPrenatal;
        $this->prenezTipo           = $prenezTipo;
        $this->totalNacYears        = $totalNacYears;
        $this->hemNacYears          = $hemNacYears;

        $this->macNacYears          = $macNacYears;
        $this->hemDestetadas        = $hemDestetadas;
        $this->macDestetados        = $macDestetados;
        $this->totalDestete         = $totalDestete;
        $this->percentDesteteHem    = $percentDesteteHem;
        $this->percentDesteteMac    = $percentDesteteMac;
        $this->percentTotalDestete  = $percentTotalDestete;
        $this->lecas                = $lecas;


        $this->vientresLactancia    = $vientresLactancia;
        $this->promProdccVientre    = $promProdccVientre;
        $this->promProdccAM         = $promProdccAM;
        $this->promProdccPM         = $promProdccPM;
        $this->lecrs                = $lecrs;
        $this->prodAM               = $prodAM;
        $this->prodPM               = $prodPM;
        $this->prodTotalYear        = $prodTotalYear;

        $this->diasdelactancia      = $diasdelactancia;
        $this->indiceLech           = $indiceLech;
     
        $this->tasaPartosFinca           = $tasaPartosFinca;

        $this->formato      = $formato;
        $this->logoFinca    = $logoFinca;
        $this->logoSistema  = $logoSistema;
     
    }

    public function view(): View
    {
        return view('reports.xls.indicadores_productivos', [

            'finca'             =>    $this->finca,    
            'fechadereporte'    =>    $this->fechadereporte, 
            'r_yearscontable'   =>    $this->r_yearscontable,
            'r_years'           =>    $this->r_years, 
            'tasaPrenezFinca'   =>    $this->tasaPrenezFinca,
            'vientresServidas'  =>    $this->vientresServidas,
            'tasaServicio'      =>    $this->tasaServicio, 
            'nroPartos'         =>    $this->nroPartos, 
            'promIEP'           =>    $this->promIEP,   
            'vientresPrenYears' =>    $this->vientresPrenYears,
            'promIDA'           =>    $this->promIDA,  
            'tasaAborto'        =>    $this->tasaAborto,
            'servicioPrenez'    =>    $this->servicioPrenez,
            'tasaPrePrimerServ' =>    $this->tasaPrePrimerServ,
            'tasaPerdidasPrenatal'  =>    $this->tasaPerdidasPrenatal,
            'prenezTipo'            =>    $this->prenezTipo,
            'totalNacYears'         =>    $this->totalNacYears,   
            'hemNacYears'           =>    $this->hemNacYears,
            'macNacYears'       =>    $this->macNacYears,    
            'hemDestetadas'     =>    $this->hemDestetadas,    
            'macDestetados'     =>    $this->macDestetados, 
            'totalDestete'      =>    $this->totalDestete,    
            'percentDesteteHem' =>    $this->percentDesteteHem, 
            'percentDesteteMac' =>    $this->percentDesteteMac, 
            'percentTotalDestete'   =>    $this->percentTotalDestete,
            'lecas'                 =>    $this->lecas,  
            'vientresLactancia'     =>    $this->vientresLactancia,  
            'promProdccVientre'     =>    $this->promProdccVientre, 
            'promProdccAM'          =>    $this->promProdccAM, 
            'promProdccPM'          =>    $this->promProdccPM, 
            'lecrs'             =>    $this->lecrs, 
            'prodAM'            =>    $this->prodAM,
            'prodPM'            =>    $this->prodPM,   
            'prodTotalYear'     =>    $this->prodTotalYear,
            'diasdelactancia'   =>    $this->diasdelactancia, 
            'indiceLech'            =>    $this->indiceLech,
            'tasaPartosFinca'       =>    $this->tasaPartosFinca,
              
            'formato'               =>    $this->formato, 
            'logoFinca'             =>    $this->logoFinca, 
            'logoSistema'           =>    $this->logoSistema,
            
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
