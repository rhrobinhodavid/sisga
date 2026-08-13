<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgtanque extends Model
{
    use HasFactory;

    // 
    public static function filtrarTanque($id_finca, $id)
    {
        return \App\Models\sgtanque::where ('id_finca','=', $id_finca)->where('id',$id)
        ->get();
    }
}
