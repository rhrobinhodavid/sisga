<?php

namespace App\Exports;

use App\Models\sgleca;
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


class ProduccionEspecificoExport implements FromView, ShouldQueue, WithDrawings
{
    use Exportable;
    
    public function __construct($fechadereporte,$finca,$fechaUbicar,$prodLactea,$prodPotrero, $prodLote, $r_loteprod, $r_potrero, $r_serie, $r_orden, $r_ida, $r_iep, $r_obser, $r_fadesde, $r_ordertype, $formato, $logoFinca, $logoSistema, $cantregistro, $prodLacteaAnte, $fechaPesaje, $interParto){
        
        $this->fechadereporte   = $fechadereporte;
        $this->finca            = $finca;
        $this->fechaUbicar      = $fechaUbicar;

        $this->prodLactea       = $prodLactea;
        $this->prodPotrero      = $prodPotrero;
        $this->prodLote         = $prodLote;

        $this->r_loteprod       = $r_loteprod;
        $this->r_potrero        = $r_potrero;
        $this->r_serie          = $r_serie;

        $this->r_orden          = $r_orden;
        $this->r_ida            = $r_ida;
        $this->r_iep            = $r_iep;

        $this->r_obser          = $r_obser;
        $this->r_fadesde        = $r_fadesde;
        $this->r_ordertype      = $r_ordertype;

        $this->formato          = $formato;
        $this->logoFinca        = $logoFinca;
        $this->logoSistema      = $logoSistema;
        $this->cantregistro     = $cantregistro;
        $this->prodLacteaAnte   = $prodLacteaAnte;
        $this->fechaPesaje      = $fechaPesaje;
        $this->interParto      = $interParto;
    }

    public function view(): View
    {
        
        return view('reports.xls.produccion_especifica', [
            
            'fechadereporte'    =>    $this->fechadereporte,
            'finca'             =>    $this->finca,  
            'fechaUbicar'       =>    $this->fechaUbicar,
            'prodLactea'        =>    $this->prodLactea,
            'prodPotrero'       =>    $this->prodPotrero,
            'prodLote'          =>    $this->prodLote,
            'r_loteprod'        =>    $this->r_loteprod,
            'r_potrero'         =>    $this->r_potrero,
            'r_serie'           =>    $this->r_serie,
            'r_orden'           =>    $this->r_orden, 
            'r_ida'             =>    $this->r_ida,
            'r_iep'             =>    $this->r_iep, 
            'r_obser'           =>    $this->r_obser,
            'r_fadesde'         =>    $this->r_fadesde, 
            'r_ordertype'       =>    $this->r_ordertype,
            'formato'           =>    $this->formato,
            'logoFinca'         =>    $this->logoFinca,
            'logoSistema'       =>    $this->logoSistema,
            'cantregistro'      =>    $this->cantregistro,
            'prodLacteaAnte'    =>    $this->prodLacteaAnte,
            'fechaPesaje'       =>    $this->fechaPesaje,
            'interParto'        =>    $this->interParto,
          

        ]);
    }

    # Permite mostrar los logos de los repotes
    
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
