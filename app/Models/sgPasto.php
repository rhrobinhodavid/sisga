<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgPasto extends Model
{
    use HasFactory;

    #Relación n:n potrero->pastos
    public function sgPotrero(){

        return $this->belongsToMany('App\Models\sgPotrero')->withTimesTamps();
    }

}
