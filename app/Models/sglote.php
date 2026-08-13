<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sglote extends Model
{
    use HasFactory;
 
    protected $primaryKey = "id_lote";
    //protected $primaryKey = "slug";
    
    protected $table = 'sglotes';
    
    protected $fillable = [
        'nombre_lote'
      ];

    public function sluggable ()
    {
        return [
            'slug' => [
                'source' => 'nombre_lote'
            ]
        ];
    }

    public static function filtrarlote($id_finca, $tipo){
        
        return \App\Models\sglote::where ([
                                          ['tipo','=', $tipo],
                                          ['id_finca',$id_finca], 
                                          ])
        ->get();

    }

    # Obtenemos la tipologia prouesta
    public static function filterlotefinca($id_finca)
    {
            return \App\Models\sglote::where ([
                                             ['id_finca','=', $id_finca],
                                             ['tipo','=','Estrategico']
                                            ])
            ->get();
    }

}
