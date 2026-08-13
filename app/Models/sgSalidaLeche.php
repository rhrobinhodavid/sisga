<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgSalidaLeche extends Model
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
        'id_tanque',
        'temperatura',
        'id_finca', 
        'user_id',
    ];

}
