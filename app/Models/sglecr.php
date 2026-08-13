<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sglecr extends Model
{
    use HasFactory;

    protected $fillable = [
        'fecha',
        'cant',
        'ltam',
        'ltpm', 
        'ltcria',
        'ltcria_am',
        'ltcria_pm',
        'destinoentrega',
        'vaquera',
        'id_tanque',
        'id_finca',
        'status', 
        'cant_entrada',
        'status_am',
        'status_pm'
    ];

    # Esta funcion nos permitira obtener el ultimo registro de entrada 
    # Al filtrar por tanque.
    public static function ultimoRegistro($id_finca, $id)
    {
        return \App\Models\sglecr::where ('id_finca','=', $id_finca)->where('id_tanque',$id)
            ->orderBy('fecha','DESC')->first();
            
    }


}
