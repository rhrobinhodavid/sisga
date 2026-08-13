<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgProducts extends Model
{
    use HasFactory;


    public function sgproveedor(){

        return $this->belongsToMany('App\Models\sgproveedor','sg_product_sgproveedor','product_id','proveedor_id')->withTimesTamps();
    }
}
