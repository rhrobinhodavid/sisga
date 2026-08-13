<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgAutoOutMilk extends Model
{
    use HasFactory;
    protected $fillable = [
        'fecha',
        'cant_salida',
        'cliente',
        'caso', 
        'resp',
        'ltam', 
        'ltpm',
        'fecha_prod',
        'observ', 
        'cant_entregada',
        'difmanejo',
        'lecheprocesada',
        'quesoproducido',
        'factor',
        'remanente',
        'tipoqueso_id',
        'id_tanque',
        'temperatura',
        'id_finca', 
        'user_id',
        'status',
        'resumen_id'
    ];
}
