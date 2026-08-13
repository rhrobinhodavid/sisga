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


class TrabajoCampo implements FromView, ShouldQueue, WithDrawings
{
    use Exportable;

    public function __construct($finca, $nombreTrabajoCampo, $fechadereporte, $r_tc, $r_tc_lote, $r_diagnostico, $r_patologia,$r_paso,$r_observa,$r_orden,$r_tipo, $trabajoCampoAgrup,$contPasadoMangaDetail, $cantPasadoManga,$contNoPasadoMangaDetail,$serieNoPasado, $workCampaing, $cantNoPasadoManga, $cant_paso, $autoProcessResults,$cant_eval, $cant_diagnostico, $prenezTipoCount, $trabajoCampo, $vtrsPorLotes, $tipologia, $patologias, $reportTipo, $cant_regist, $criasPorLotes, $logoFinca, $logoSistema , $formato, $totalVtrs, $totalVtrsPn,$arrayDistribucion,$arrayCount, $arraySegunTc,$arrayCountSegunTc, $r_ordertype, $PromediosCria){
        
        $this->finca                    = $finca;
        $this->nombreTrabajoCampo       = $nombreTrabajoCampo;
        $this->fechadereporte           = $fechadereporte;
        $this->r_tc                     = $r_tc;
        $this->r_tc_lote                = $r_tc_lote;
        $this->r_diagnostico            = $r_diagnostico;
        $this->r_patologia              = $r_patologia;
        $this->r_paso                   = $r_paso;
        $this->r_observa                = $r_observa;
        $this->r_orden                  = $r_orden;
        $this->r_tipo                   = $r_tipo;
        $this->trabajoCampoAgrup        = $trabajoCampoAgrup;
        $this->contPasadoMangaDetail    = $contPasadoMangaDetail;
        $this->cantPasadoManga          = $cantPasadoManga;
        $this->contNoPasadoMangaDetail  = $contNoPasadoMangaDetail;
        $this->serieNoPasado            = $serieNoPasado;
        $this->workCampaing             = $workCampaing;
        $this->cantNoPasadoManga        = $cantNoPasadoManga;
        $this->cant_paso                = $cant_paso;
        $this->autoProcessResults       = $autoProcessResults;
        $this->cant_eval                = $cant_eval;
        $this->cant_diagnostico         = $cant_diagnostico;
        $this->prenezTipoCount          = $prenezTipoCount;
        $this->trabajoCampo             = $trabajoCampo;
        $this->vtrsPorLotes             = $vtrsPorLotes;
        $this->tipologia                = $tipologia;
        $this->patologias               = $patologias;
        $this->reportTipo               = $reportTipo;
        $this->cant_regist              = $cant_regist;
        $this->criasPorLotes            = $criasPorLotes;

        $this->logoFinca                = $logoFinca;
        $this->logoSistema              = $logoSistema;
        $this->formato                  = $formato;
        $this->totalVtrs                = $totalVtrs;
        $this->totalVtrsPn              = $totalVtrsPn;

        $this->arrayDistribucion        = $arrayDistribucion;
        $this->arrayCount               = $arrayCount;

        $this->arraySegunTc             = $arraySegunTc;
        $this->arrayCountSegunTc        = $arrayCountSegunTc;
        $this->r_ordertype              = $r_ordertype;
        $this->PromediosCria            = $PromediosCria;


    }


    public function view(): View
    {
        return view('reports.xls.trabajo_campo_detalle', [
            
        'finca'                 => $this->finca,                    
        'nombreTrabajoCampo'    => $this->nombreTrabajoCampo ,      
        'fechadereporte'        => $this->fechadereporte,           
        'r_tc'                  => $this->r_tc,                    
        'r_tc_lote'             => $this->r_tc_lote,                
        'r_diagnostico'         => $this->r_diagnostico ,          
        'r_patologia'           => $this->r_patologia,              
        'r_paso'                => $this->r_paso,                  
        'r_observa'             => $this->r_observa,                
        'r_orden'               => $this->r_orden,                  
        'r_tipo'                => $this->r_tipo,                   
        'trabajoCampoAgrup'     => $this->trabajoCampoAgrup,        
        'contPasadoMangaDetail'     => $this->contPasadoMangaDetail,    
        'cantPasadoManga'           => $this->cantPasadoManga,          
        'contNoPasadoMangaDetail'   => $this->contNoPasadoMangaDetail,  
        'serieNoPasado'         => $this->serieNoPasado,            
        'workCampaing'          => $this->workCampaing,             
        'cantNoPasadoManga'     => $this->cantNoPasadoManga,        
        'cant_paso'             => $this->cant_paso,                
        'autoProcessResults'    => $this->autoProcessResults,       
        'cant_eval'             => $this->cant_eval,                
        'cant_diagnostico'      => $this->cant_diagnostico,         
        'prenezTipoCount'           => $this->prenezTipoCount,          
        'trabajoCampo'              => $this->trabajoCampo,             
        'vtrsPorLotes'              => $this->vtrsPorLotes,             
        'tipologia'                 => $this->tipologia,                
        'patologias'                => $this->patologias, 
        'reportTipo'                => $this->reportTipo,  
        'cant_regist'               => $this->cant_regist,  
        'criasPorLotes'             => $this->criasPorLotes, 

        'logoFinca'               => $this->logoFinca,  
        'logoSistema'             => $this->logoSistema, 

        'formato'                 => $this->formato, 
        'totalVtrs'               => $this->totalVtrs, 
        'totalVtrsPn'             => $this->totalVtrsPn,

        'arrayDistribucion'       => $this->arrayDistribucion,
        'arrayCount'              => $this->arrayCount,

        'arraySegunTc'            => $this->arraySegunTc,
        'arrayCountSegunTc'       => $this->arrayCountSegunTc,

        'r_ordertype'             => $this->r_ordertype,
        'PromediosCria'           => $this->PromediosCria,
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
