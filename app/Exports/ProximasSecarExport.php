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

class ProximasSecarExport implements FromView, ShouldQueue, WithDrawings
{
   

    use Exportable;

   
    public function __construct($fechadereporte,$finca,$proxSecar, $r_serie, $r_tipo, $r_fcupdesde, $r_fcuphasta, $r_fproxdesde, $r_fproxhasta,$r_orden,$r_ordertype,$r_ida,$r_iep,$formato,$logoFinca,$logoSistema,$cantregistro, $fechaHoy, $diasSecado, $sgLecasProm, $tipologia){
        
        $this->fechadereporte    = $fechadereporte;
        $this->finca             = $finca;
        $this->proxSecar         = $proxSecar;
        $this->r_serie           = $r_serie;
        $this->r_serie           = $r_serie;
        $this->r_tipo            = $r_tipo;
        $this->r_fcupdesde       = $r_fcupdesde;
        $this->r_fcuphasta       = $r_fcuphasta;
        $this->r_fproxdesde      = $r_fproxdesde;
        $this->r_fproxhasta      = $r_fproxhasta;
        $this->r_orden           = $r_orden;
        $this->r_ordertype       = $r_ordertype;
        $this->r_ida             = $r_ida;
        $this->r_iep             = $r_iep;
        $this->formato           = $formato;
        $this->logoFinca         = $logoFinca;
        $this->logoSistema       = $logoSistema;
        $this->cantregistro      = $cantregistro;
        $this->fechaHoy          = $fechaHoy;
        $this->diasSecado        = $diasSecado;
        $this->sgLecasProm       = $sgLecasProm;
        $this->tipologia         = $tipologia;
    }

    public function view(): View
    {
        
        return view('reports.xls.proximas_secar', [
           
            'fechadereporte'    =>$this->fechadereporte,
            'finca'             =>$this->finca,  
            'proxSecar'         =>$this->proxSecar,
            'r_serie'           =>$this->r_serie, 
            'r_serie'           =>$this->r_serie,
            'r_tipo'            =>$this->r_tipo, 
            'r_fcupdesde'       =>$this->r_fcupdesde, 
            'r_fcuphasta'       =>$this->r_fcuphasta, 
            'r_fproxdesde'      =>$this->r_fproxdesde,
            'r_fproxhasta'      =>$this->r_fproxhasta, 
            'r_orden'           =>$this->r_orden,
            'r_ordertype'       =>$this->r_ordertype,
            'r_ida'             =>$this->r_ida,
            'r_iep'             =>$this->r_iep, 
            'formato'           =>$this->formato,
            'logoFinca'         =>$this->logoFinca,
            'logoSistema'       =>$this->logoSistema,
            'cantregistro'      =>$this->cantregistro,
            'fechaHoy'          =>$this->fechaHoy,
            'diasSecado'        =>$this->diasSecado,
            'sgLecasProm'       =>$this->sgLecasProm,
            'tipologia'         =>$this->tipologia,

       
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
