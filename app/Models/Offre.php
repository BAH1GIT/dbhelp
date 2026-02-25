<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
  protected  $fillable=[
    'mission_id',
    'executant_id',
    'montant',
    'message',
    'status'
  ];

  public function executant(){
    return $this->belongsTo(Utilisateur::class,'executant_id');
  }
   public function mission(){
    return $this->belongsTo(Mission::class,'mission_id');
  }
}



