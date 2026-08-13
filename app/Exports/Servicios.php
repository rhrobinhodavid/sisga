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

class Servicios implements FromView, ShouldQueue, WithDrawings
{
     use Exportable;

    private $partos;
    private $nombrefinca;
    private $fechadereporte;
    private $cantregistro;
    private $rangofechadesde;
    private $rangofechahasta;

    
    public function __construct($finca,$servicios,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$fechaproyectada,$pajuelasSegundoServ,$pajuelas,$tserv_ini,$operadorBusqueda,$countPrimerServicio, $countSegundoServicio,$pajussCont, $tipoReporte, $primerServicio,$segundoServicio,$count,$palpaciones,$idlote,$repaso,$montaMacho,$montaServicios,$r_serie,$r_operatorSelect, $r_tserv, $r_fsdesde,$r_fshasta, $r_ordenserie, $r_ordertypeserie, $r_ordertypeservicio,$r_ordenservicio , $r_tipe, $formato,$logoFinca, $logoSistema, $r_paju, $celosServicios, $cPS, $cPNomi, $totalPrenezNomi, $arrayCollapse, $r_mostrar, $arrayCollapsePalpa, $arrayDiag, $optionValue, $usuario, $servTotal){
        
        $this->finca = $finca;
        $this->servicios = $servicios;
        $this->fechadereporte = $fechadereporte;
        $this->cantregistro = $cantregistro;
        $this->rangofechadesde = $rangofechadesde;
        $this->rangofechahasta = $rangofechahasta; 
        $this->fechaproyectada = $fechaproyectada;
        $this->pajuelasSegundoServ = $pajuelasSegundoServ; 
        $this->pajuelas            = $pajuelas;
        $this->tserv_ini           = $tserv_ini;
        $this->operadorBusqueda    = $operadorBusqueda;
        $this->countPrimerServicio = $countPrimerServicio;
        $this->countSegundoServicio = $countSegundoServicio;
        $this->pajussCont          = $pajussCont;
        $this->tipoReporte         = $tipoReporte;
        $this->primerServicio      = $primerServicio;
        $this->segundoServicio     = $segundoServicio;
        $this->count            = $count;
        $this->palpaciones      = $palpaciones;
        $this->idlote           = $idlote;
        $this->repaso           = $repaso;
        $this->montaMacho       = $montaMacho;
        $this->montaServicios      = $montaServicios;

        $this->r_serie          = $r_serie;
        $this->r_operatorSelect  = $r_operatorSelect;
        $this->r_tserv          = $r_tserv;
        $this->r_fsdesde        = $r_fsdesde;
        $this->r_fshasta        = $r_fshasta;

        $this->r_ordenserie     = $r_ordenserie;
        $this->r_ordertypeserie = $r_ordertypeserie;

        $this->r_ordertypeservicio = $r_ordertypeservicio;
        $this->r_ordenservicio     = $r_ordenservicio;


        $this->r_tipe           = $r_tipe;
        $this->formato          = $formato;
        $this->logoFinca        = $logoFinca;
        $this->logoSistema      = $logoSistema;
        $this->r_paju           = $r_paju;
        $this->celosServicios   = $celosServicios;
        $this->cPS              = $cPS;
        $this->cPNomi           = $cPNomi;
        $this->totalPrenezNomi  = $totalPrenezNomi;
        $this->arrayCollapse    = $arrayCollapse;
        $this->arrayCollapsePalpa    = $arrayCollapsePalpa;
        $this->r_mostrar        = $r_mostrar;
        $this->arrayDiag       = $arrayDiag;
        $this->optionValue       = $optionValue;
        $this->usuario          = $usuario;
        $this->servTotal          = $servTotal;
      
    
    }

    public function view(): View
    {
        
        return view('reports.xls.servicios', [
            'servicios'         => $this->servicios,
            'finca'             => $this->finca,
            'fechadereporte'    => $this->fechadereporte,
            'cantregistro'      => $this->cantregistro,
            'rangofechadesde'   => $this->rangofechadesde,
            'rangofechahasta'   => $this->rangofechahasta,
            'fechaproyectada'       => $this->fechaproyectada,
            'pajuelasSegundoServ'   => $this->pajuelasSegundoServ,
            'pajuelas'              => $this->pajuelas,
            'tserv_ini'             => $this->tserv_ini,
            'operadorBusqueda'      => $this->operadorBusqueda,
            'countPrimerServicio'   => $this->countPrimerServicio,
            'countSegundoServicio'  => $this->countSegundoServicio,
            'pajussCont'            => $this->pajussCont,

            'tipoReporte'       => $this->tipoReporte,    
            'primerServicio'    => $this->primerServicio,    
            'segundoServicio'   => $this->segundoServicio,    
            'count'             => $this->count,    
            'palpaciones'       => $this->palpaciones,    
            'idlote'            => $this->idlote,    
            'repaso'            => $this->repaso,    
            'montaMacho'        => $this->montaMacho,    
            'montaServicios'       => $this->montaServicios,

            'r_serie'           => $this->r_serie,
            'r_operatorSelect'  => $this->r_operatorSelect,
            'r_tserv'           => $this->r_tserv,
            'r_fsdesde'         => $this->r_fsdesde,
            'r_fshasta'         => $this->r_fshasta,
            

            'r_ordenserie'      => $this->r_ordenserie,     
            'r_ordertypeserie'  => $this->r_ordertypeserie, 

            'r_ordertypeservicio'   => $this->r_ordertypeservicio, 
            'r_ordenservicio'       => $this->r_ordenservicio, 

            'r_tipe'            => $this->r_tipe,               
            'formato'           => $this->formato,
            'logoFinca'         => $this->logoFinca,
            'logoSistema'       => $this->logoSistema,
            'r_paju'            => $this->r_paju,
            'celosServicios'    => $this->celosServicios,
            'cPS'               => $this->cPS,
            'cPNomi'            => $this->cPNomi,
            'totalPrenezNomi'   => $this->totalPrenezNomi,
            'arrayCollapse'     => $this->arrayCollapse,
            'arrayCollapsePalpa'    => $this->arrayCollapsePalpa,
            'r_mostrar'             => $this->r_mostrar,
            'arrayDiag'             => $this->arrayDiag,
            'optionValue'           => $this->optionValue,
            'usuario'           => $this->usuario,
            'servTotal'         => $this->servTotal,


        ]);
    }

    # Permite mostrar los logos de los repotes
    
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
