<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class statutColier extends Model
{
     protected $table = 'stat_coliers'; 
    protected $fillable = [
    'id',
      'id_livraison',
      'id_colier',
      'statut',

    ];
    use HasFactory;
    public function colier()
    {
        return $this->belongsTo(Colier::class, 'id_colier');
    }

    public function livraison()
    {
        return $this->belongsTo(Livraison::class, 'id_livraison');
    }
}