<?php

namespace App\Exports;

use App\Models\sgleca;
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

class LactanciaEspecificaExport implements FromView, ShouldQueue, WithDrawings
{
    

    use Exportable;

    public function __construct($finca,$fechadereporte,$prodLactea,$prodLacteaGrup, $lactAjustada, $r_potrero, $r_fadesde,$r_fahasta, $r_serie, $r_loteProd,$r_dia1, $r_dia2, $r_dia3, $r_humedad, $r_temperatura, $r_alimento, $r_obser, $promAM, $promPM, $promTl,$promAc, $promPz, $nroVientre, $datoSerie,$cantregistro, $r_orden,$formato,$logoFinca,$logoSistema,$produccionIdeal, $rankingProduccion){
        
        $this->finca            = $finca;
        $this->fechadereporte   = $fechadereporte;
        $this->prodLactea       = $prodLactea;
        $this->prodLacteaGrup   = $prodLacteaGrup;
        $this->lactAjustada     = $lactAjustada;
        $this->r_potrero        = $r_potrero;
        $this->r_fadesde        = $r_fadesde;
        $this->r_fahasta        = $r_fahasta;
        $this->r_serie          = $r_serie;
        $this->r_loteProd       = $r_loteProd;
        $this->r_dia1           = $r_dia1;
        $this->r_dia2           = $r_dia2;
        $this->r_dia3           = $r_dia3;
        $this->r_humedad        = $r_humedad;
        $this->r_temperatura    = $r_temperatura;
        $this->r_alimento       = $r_alimento;
        $this->r_obser          = $r_obser;
        $this->promAM           = $promAM;
        $this->promPM           = $promPM;
        $this->promTl           = $promTl;
        $this->promAc           = $promAc;
        $this->promPz           = $promPz;
        $this->nroVientre       = $nroVientre;
        $this->datoSerie       = $datoSerie;
        $this->cantregistro     = $cantregistro;
        $this->r_orden          = $r_orden;
        $this->formato          = $formato;
        $this->logoFinca        = $logoFinca;
        $this->logoSistema      = $logoSistema;
        $this->rankingProduccion      = $rankingProduccion;
        $this->produccionIdeal      = $produccionIdeal;
        



    }

    public function view(): View
    {
        
        return view('reports.xls.produccion_lactea', [
           
            'finca'             =>  $this->finca,        
            'fechadereporte'    =>  $this->fechadereporte,
            'prodLactea'        =>  $this->prodLactea,  
            'prodLacteaGrup'    =>  $this->prodLacteaGrup,
            'lactAjustada'      =>  $this->lactAjustada, 
            'r_potrero'         =>  $this->r_potrero,
            'r_fadesde'         =>  $this->r_fadesde, 
            'r_fahasta'         =>  $this->r_fahasta, 
            'r_serie'           =>  $this->r_serie,  
            'r_loteProd'        =>  $this->r_loteProd, 
            'r_dia1'            =>  $this->r_dia1,
            'r_dia2'            =>  $this->r_dia2, 
            'r_dia3'            =>  $this->r_dia3,
            'r_humedad'         =>  $this->r_humedad, 
            'r_temperatura'     =>  $this->r_temperatura, 
            'r_alimento'        =>  $this->r_alimento,
            'r_obser'           =>  $this->r_obser,
            'promAM'            =>  $this->promAM,
            'promPM'            =>  $this->promPM, 
            'promTl'            =>  $this->promTl,
            'promAc'            =>  $this->promAc,
            'promPz'            =>  $this->promPz, 
            'nroVientre'        =>  $this->nroVientre,
            'datoSerie'         =>  $this->datoSerie, 
            'cantregistro'      =>  $this->cantregistro, 
            'r_orden'           =>  $this->r_orden,
            'formato'           =>  $this->formato,
            'logoFinca'         =>  $this->logoFinca,
            'logoSistema'       =>  $this->logoSistema,
            'rankingProduccion' =>  $this->rankingProduccion,
            'produccionIdeal'   =>  $this->produccionIdeal,
            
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
