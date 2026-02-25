<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Foundation\Auth\User as Authenticatable;
class Utilisateur extends Authenticatable

// class Utilisateur extends Model
{   
    protected $table = 'utilisateurs';

    protected $fillable = [

        'nom','email','telephone','role','password',
        'ville','longitude','latitude'
    ];
    protected $hidden =  [
        'password','remember_token'
    ];

    public function missions()
    {
        return $this->hasMany(Mission::class, 'client_id');
    }
    public function offres()
    {
        return $this->hasMany(Offre::class, 'executant_id');
    }

    public function payementsRecu()
    {
        return $this->hasMany(Payement::class, 'executant_id');
    }
    public function payementsEffectues()
    {
        return $this->hasMany(Payement::class, 'client_id');
    }
    public function conclusionsRecu()
    {
        return $this->hasMany(Conclusion::class, 'executant_id');
    }
    public function conclusionsEffectues()
    {
        return $this->hasMany(Conclusion::class, 'client_id');
    }
     // Offres reçues par le client via ses missions
    public function offresRecues()
    {
        return $this->hasManyThrough(
            Offre::class,
            Mission::class,
            'client_id',  
            'mission_id',
            'id',         
            'id'          
        );
    }
}
