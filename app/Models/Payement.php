<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payement extends Model
{
    protected $fillable = [
        'mission_id', 'client_id', 'executant_id', 'montant', 'status','liberable'
    ];

    protected $casts = [
        'liberable'=>'boolean'
    ];
    public function mission(){
        return $this->belongsTo(Mission::class,'mission_id');
    }
    public function clients(){
        return $this->belongsTo(Utilisateur::class,'client_id');
    }
    public function executant(){
        return $this->belongsTo(Utilisateur::class,'executant_id');
    }
}
