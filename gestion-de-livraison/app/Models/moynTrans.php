<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MoynTrans extends Model
{
    protected $table = 'moyn_transps';

    protected $fillable = [
        'matricule',
        'id_poid_taraifs',
        'type',
    ];

    public function poidsTarif()
    {
        return $this->belongsTo(PoidsTarif::class, 'id_poid_taraifs');
    }
  public function coliers()
    {
        return $this->hasMany(Colier::class, 'id_moyn_transps');
    }
  public function livraison()
    {
        return $this->hasMany(livraison::class,'id_moyn_transps');
    }
}
