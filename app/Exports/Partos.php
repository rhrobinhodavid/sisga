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


class Partos implements FromView, ShouldQueue, WithDrawings
{
    use Exportable;

    private $partos;
    private $finca;
    private $fechadereporte;
    private $cantregistro;
    private $rangofechadesde;
    private $rangofechahasta;

    private $cantCria1;
    private $cantCria2;
    private $totalCria;
    private $partosPromAnimal;
    private $promServicio;
    private $promIentPart;
    private $promPesoAlNacer;

    private $totalHembra;
    private $totalMacho;
    
    public function __construct($finca,$partos,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$cantCria1,$cantCria2,$totalCria,$partosPromAnimal,$promServicio,$promIentPart,$promPesoAlNacer,$totalHembra,$totalMacho,$pD, $pesoEspecificoDestete, $r_serie, $r_fpdesde, $r_fphasta,$r_toros,$r_pajuela,$r_orden,$formato, $logoFinca,$logoSistema, $tipologia, $condiCorpo,$r_nroparto,$r_ida,$r_operador, $r_ordertype){
        
        $this->finca = $finca;
        $this->partos = $partos;
        $this->fechadereporte = $fechadereporte;
        $this->cantregistro = $cantregistro;
        $this->rangofechadesde = $rangofechadesde;
        $this->rangofechahasta = $rangofechahasta; 
        
        $this->cantCria1 = $cantCria1;

        $this->cantCria2 = $cantCria2; 
        $this->totalCria = $totalCria;
        $this->partosPromAnimal = $partosPromAnimal;
        $this->promServicio = $promServicio;

        $this->promIentPart = $promIentPart;
        $this->promPesoAlNacer = $promPesoAlNacer;

        $this->totalHembra = $totalHembra; 
        $this->totalMacho = $totalMacho; 
        $this->pD = $pD; 
        $this->pesoEspecificoDestete = $pesoEspecificoDestete; 


        $this->r_serie      = $r_serie; 
        $this->r_fpdesde    = $r_fpdesde; 
        $this->r_fphasta    = $r_fphasta; 
        $this->r_toros      = $r_toros; 
        $this->r_pajuela    = $r_pajuela; 
        $this->r_orden  = $r_orden; 
        $this->formato  = $formato; 
        $this->logoFinca    = $logoFinca; 
        $this->logoSistema  = $logoSistema; 

        $this->tipologia   = $tipologia; 
        $this->condiCorpo  = $condiCorpo; 

        $this->r_nroparto  = $r_nroparto;
        $this->r_ida       = $r_ida;
        $this->r_operador  = $r_operador;
        $this->r_ordertype  = $r_ordertype;

    }

    public function view(): View
    {
        
        return view('reports.partos', [
            'partos'                    => $this->partos,
            'finca'                     => $this->finca,
            'fechadereporte'            => $this->fechadereporte,
            'cantregistro'              => $this->cantregistro,
            'rangofechadesde'           => $this->rangofechadesde,
            'cantCria1'                 => $this->cantCria1,
            'cantCria2'                 => $this->cantCria2, 
            'totalCria'                 => $this->totalCria,
            'partosPromAnimal'          => $this->partosPromAnimal,
            'promServicio'              => $this->promServicio,
            'promIentPart'              => $this->promIentPart,
            'promPesoAlNacer'           => $this->promPesoAlNacer,
            'totalHembra'               => $this->totalHembra,
            'totalMacho'                => $this->totalMacho,
            'pD'                        => $this->pD,
            'pesoEspecificoDestete'     => $this->pesoEspecificoDestete,

            'r_serie'       => $this->r_serie,
            'r_fpdesde'     => $this->r_fpdesde,
            'r_fphasta'     => $this->r_fphasta,
            'r_toros'       => $this->r_toros,
            'r_pajuela'     => $this->r_pajuela,
            'r_orden'       => $this->r_orden,
            'formato'       => $this->formato,
            'logoFinca'     => $this->logoFinca,
            'logoSistema'   => $this->logoSistema,

            'tipologia'     => $this->tipologia,
            'condiCorpo'    => $this->condiCorpo,

            'r_nroparto'    => $this->r_nroparto,
            'r_ida'         => $this->r_ida,
            'r_operador'    => $this->r_operador,
            'r_ordertype'   => $this->r_ordertype,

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
