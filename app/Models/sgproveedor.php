<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgproveedor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_apellido', 
      ];

    public function sgProducts(){

        return $this->belongsToMany('App\Models\sgProducts','sg_product_sgproveedor','proveedor_id','product_id')->withTimesTamps();
    }
}
