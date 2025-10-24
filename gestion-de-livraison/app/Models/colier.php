<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Colier extends Model
{   use HasApiTokens, HasFactory, Notifiable,HasRoles;
    protected $table = 'coliers';
    protected $fillable = [
        'titre',
        'numero',
        'description',
        'statut',
        'adresse_recept',
        'id_client',
        'id_moyn_transps',
    ];
    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client');
    }
    public function moynTransp()
    {
        return $this->belongsTo(MoynTrans::class, 'id_moyn_transps');
    }
    public function factures()
    {
        return $this->hasOne(Facture::class, 'id_colier');
    }
    // Relation avec les livraisons (pivot statut_colier)
    public function livraison()
    {
        return $this->belongsToMany(Livraison::class, 'stat_coliers', 'id_colier', 'id_livraison')
                    ->withPivot('statut');
    } }
   

