<?php

namespace App\Exports;

use App\Models\sgResumenSalidaLeche;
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

class SalidaDiariaLeche implements FromView, ShouldQueue, WithDrawings
{
    use Exportable;

    public function __construct($finca,$fechadereporte, $salidaDiaria, $responsable,$r_resp, $r_orden, $r_fadesde, $r_fahasta, $r_caso, $r_destino, $r_obser, $r_ordenType, $r_tanque, $formato, $logoFinca, $logoSistema, $cantregistro){
        
        $this->finca            = $finca;
        $this->fechadereporte   = $fechadereporte;
        $this->salidaDiaria     = $salidaDiaria;

        $this->responsable      = $responsable;
        $this->r_resp           = $r_resp;
        $this->r_orden          = $r_orden;


        $this->r_fadesde        = $r_fadesde;
        $this->r_fahasta        = $r_fahasta;
        $this->r_caso           = $r_caso;

        $this->r_destino        = $r_destino;
        $this->r_obser          = $r_obser;
        $this->r_ordenType      = $r_ordenType;

        $this->r_tanque         = $r_tanque;
        $this->formato          = $formato;
        $this->logoFinca        = $logoFinca;

        $this->logoSistema      = $logoSistema;
        $this->cantregistro     = $cantregistro;
         
    }

    public function view(): View
    {
        
        return view('reports.xls.produccion_salida_diaria_lache', [
           
            'finca'             => $this->finca,
            'fechadereporte'    =>  $this->fechadereporte,
            'salidaDiaria'      =>  $this->salidaDiaria,  
            'responsable'       =>  $this->responsable,
            'r_resp'            =>  $this->r_resp,  
            'r_orden'           =>  $this->r_orden,
            'r_fadesde'         =>  $this->r_fadesde,
            'r_fahasta'         =>  $this->r_fahasta, 
            'r_caso'            =>  $this->r_caso,  
            'r_destino'         =>  $this->r_destino,  
            'r_obser'           =>  $this->r_obser,
            'r_ordenType'       =>  $this->r_ordenType,
            'r_tanque'          =>  $this->r_tanque, 
            'formato'           =>  $this->formato,   
            'logoFinca'         =>  $this->logoFinca, 
            'logoSistema'       =>  $this->logoSistema,
            'cantregistro'      =>  $this->cantregistro,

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
