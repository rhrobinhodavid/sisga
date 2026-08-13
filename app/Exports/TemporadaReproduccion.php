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



class TemporadaReproduccion implements FromView,ShouldQueue, WithDrawings
{
    
    use Exportable;
   
 
    public function __construct($finca, $r_tempReprod, $r_orden, $r_ordertype, $r_tiporeporte, $temporadaQuery, $retVal, $cicloQuery, $vtresEntrantes, $machosMonta, $countVtresEntrantes, $vientresMonta, $vientresInactivos, $vientresActivos, $preCount, $preCountInact, $conteoPartosSexo, $abortCount, $prencCount, $conteoPartosMuertosSexo, $conteoDesteteSexo, $countVinac, $countVact, $totalHembras, $totalMachos, $totalNoId, $totalabortCount, $totalprencCount, $totalNacMuertosHembras, $totalNacMuertosMachos, $totalDesteteHembras, $totalDesteteMachos,$vientresIa,$primerServ, $segundoServ, $formato, $logoFinca, $logoSistema, $fechadereporte, $rangofechadesde, $rangofechahasta, $cantregistro, $cantServ, $pajuela, $serviciosMont, $ps, $totalPajuUse, $cPlogradas ){
        


        $this->finca                    = $finca;
        $this->r_tempReprod             = $r_tempReprod;
        $this->r_orden                  = $r_orden;
        $this->r_ordertype              = $r_ordertype;
        $this->r_tiporeporte            = $r_tiporeporte;
        $this->temporadaQuery           = $temporadaQuery;
        $this->retVal                   = $retVal;
        $this->cicloQuery               = $cicloQuery;
        $this->vtresEntrantes           = $vtresEntrantes;
        $this->machosMonta              = $machosMonta;
        $this->countVtresEntrantes      = $countVtresEntrantes;
        $this->vientresMonta            = $vientresMonta;
        $this->vientresInactivos        = $vientresInactivos;
        $this->vientresActivos          = $vientresActivos;
        $this->preCount                 = $preCount;
        $this->preCountInact            = $preCountInact;
        $this->conteoPartosSexo         = $conteoPartosSexo;
        $this->abortCount               = $abortCount;
        $this->prencCount               = $prencCount;
        $this->conteoPartosMuertosSexo  = $conteoPartosMuertosSexo;
        $this->conteoDesteteSexo        = $conteoDesteteSexo;
        $this->countVinac               = $countVinac;
        $this->countVact                = $countVact;
        $this->totalHembras             = $totalHembras;
        $this->totalMachos              = $totalMachos;
        $this->totalNoId                = $totalNoId;
        $this->totalabortCount          = $totalabortCount;        
        $this->totalprencCount          = $totalprencCount;
        $this->totalNacMuertosHembras   = $totalNacMuertosHembras;
        $this->totalNacMuertosMachos    = $totalNacMuertosMachos;
        $this->totalDesteteHembras      = $totalDesteteHembras;
        $this->totalDesteteMachos       = $totalDesteteMachos;
        $this->vientresIa               = $vientresIa;
        $this->primerServ               = $primerServ;
        $this->segundoServ              = $segundoServ;
        $this->formato                  = $formato;
        $this->logoFinca                = $logoFinca;
        $this->logoSistema              = $logoSistema;
        $this->fechadereporte           = $fechadereporte;
        $this->rangofechadesde          = $rangofechadesde;
        $this->rangofechahasta          = $rangofechahasta;
        $this->cantregistro             = $cantregistro;
        $this->cantServ                 = $cantServ;
        $this->pajuela                  = $pajuela;
        $this->serviciosMont            = $serviciosMont;    
        $this->ps                       = $ps;  
        $this->totalPajuUse             = $totalPajuUse;  
        $this->cPlogradas               = $cPlogradas;


        

    }   

    public function view(): View
    {
        
        return view('reports.xls.temporada_reproduccion', [
            'finca'                 => $this->finca,
            'r_tempReprod'          => $this->r_tempReprod,
            'r_orden'               => $this->r_orden,                
            'r_ordertype'           => $this->r_ordertype,        
            'r_tiporeporte'           => $this->r_tiporeporte ,     
            'temporadaQuery'        => $this->temporadaQuery,  
            'retVal'                => $this->retVal,                  
            'cicloQuery'            => $this->cicloQuery,          
            'vtresEntrantes'        => $this->vtresEntrantes, 
            'machosMonta'           => $this->machosMonta,            
            'countVtresEntrantes'   => $this->countVtresEntrantes,      
            'vientresMonta'         => $this->vientresMonta,            
            'vientresInactivos'     =>$this->vientresInactivos,     
            'vientresActivos'       =>$this->vientresActivos,         
            'preCount'              =>$this->preCount,                 
            'preCountInact'         =>$this->preCountInact,       
            'conteoPartosSexo'      =>$this->conteoPartosSexo,         
            'abortCount'            =>$this->abortCount,               
            'prencCount'            =>$this->prencCount,               
            'conteoPartosMuertosSexo'   =>$this->conteoPartosMuertosSexo,  
            'conteoDesteteSexo'         =>$this->conteoDesteteSexo,        
            'countVinac'            =>$this->countVinac,               
            'countVact'             =>$this->countVact,                
            'totalHembras'          => $this->totalHembras,      
            'totalMachos'           => $this->totalMachos,         
            'totalNoId'             => $this->totalNoId,             
            'totalabortCount'       => $this->totalabortCount,  
            'totalprencCount'       => $this->totalprencCount,   
            'totalNacMuertosHembras' => $this->totalNacMuertosHembras,  
            'totalNacMuertosMachos' => $this->totalNacMuertosMachos,   
            'totalDesteteHembras'   => $this->totalDesteteHembras,     
            'totalDesteteMachos'    => $this->totalDesteteMachos,     
            'vientresIa'             => $this->vientresIa,             
            'primerServ'             => $this->primerServ,            
            'segundoServ'            => $this->segundoServ,          
            'formato'                => $this->formato,                 
            'logoFinca'              => $this->logoFinca,              
            'logoSistema'            => $this->logoSistema,           
            'fechadereporte'         => $this->fechadereporte,        
            'rangofechadesde'        => $this->rangofechadesde,        
            'rangofechahasta'        => $this->rangofechahasta,      
            'cantregistro'           => $this->cantregistro, 
            'cantServ'               => $this->cantServ, 
            'pajuela'                => $this->pajuela, 
            'serviciosMont'          => $this->serviciosMont, 
            'ps'                     => $this->ps, 
            'totalPajuUse'           => $this->totalPajuUse, 
            'cPlogradas'             => $this->cPlogradas,

            
        ]);
    }

    
    # Permite mostrar los logos de los repotes
    # Habilitar en caso de ser local
    /*
    public function drawings()
    {
     
        # Imagen 1  
        $drawing = new Drawing(); #solo para local; 
        
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path().$this->logoFinca); #solo para local
        
        $drawing->setHeight(60);
        $drawing->setCoordinates('A1');
        
        # Imagen 2
        $drawing2 = new Drawing(); #Solo para local
  
        $drawing2->setName('Other image');
        $drawing2->setDescription('This is a second image');
        $drawing2->setPath(public_path().$this->logoSistema); #Solo para Local


        
        $drawing2->setHeight(80);
        $drawing2->setCoordinates('N1');

        return [$drawing, $drawing2];
    }
    */

    # Deshabilitar en Local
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
