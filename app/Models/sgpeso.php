<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgpeso extends Model
{
    use HasFactory;

    public function sganims()
    {
        return $this->belongsTo('App\Models\sganim','id_serie','id');
        
    }

}
