<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class facture extends Model
{
    use HasFactory;

    protected $table = 'factures'; 
    protected $fillable = [
    'id',
      'titre',
      'date_fact',
      'total_ttc',
       'reference',	
       'id_colier',
    ];
    public function colier()
    {
        return $this->belongsTo(colier:: class,'id_colier');
    }
    

}


