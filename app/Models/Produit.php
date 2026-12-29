<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table ='produit';

    protected $fillable = ['nom','reference','prix','stock','categorie_id'];
    

    public function categorie(){

    return $this->belongsTo(categorie::class);
    }


}

