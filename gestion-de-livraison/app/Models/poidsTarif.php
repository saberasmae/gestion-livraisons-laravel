<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class poidsTarif extends Model
{
    use HasFactory;
     protected $table = 'poid_taraifs'; 
    protected $fillable = [
    'id',
      'poids_min',
      'poids_max',
      'prix',
      'ville',

    ];
    public function moyenTrans()
    {
        return $this->hasMany(moynTrans:: class ,'id_poid_taraifs');
    }
}
