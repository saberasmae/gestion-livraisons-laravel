<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class client extends  Authenticatable
{  use HasApiTokens, HasFactory, Notifiable,HasRoles;
    protected $table = 'clients'; 
    protected $fillable = [
        'id',
        'nom_complet',	
        'num_telephone'	,
        'adresse',	
        'email',
    ];
    public function coliers()
    {
        return $this->hasMany(colier:: class,'id_client');
    }
    public function factures()
{
    return $this->hasMany(Facture::class, 'id_client');
}}
