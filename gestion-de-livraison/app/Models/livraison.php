<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class livraison extends Model
{
    use HasFactory;

    protected $table = 'livraisons'; 
    protected $fillable = [
    'id',
      'id_user',
      'id_moyn_transps',
    ];
    public function  users()
        {
            return $this->belongsTo(user::class,'id_users');
        }
    
    public function moyn_transp()
        {
            return $this->belongsTo(moynTrans::class,'id_moyn_transps');
        }
    public function user()
       {
           return $this->belongsTo(User::class, 'id_user');
        }
    public function colier()
       {
           return $this->belongsToMany(Colier::class, 'stat_coliers', 'id_livraison', 'id_colier')->withPivot('statut');
       }
}