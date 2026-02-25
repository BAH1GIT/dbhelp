<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conclusion extends Model
{
  protected  $fillable=[
  'mission_id', 'client_id', 'executant_id', 'rating', 'commentaire','validation_client'
  ];

  protected $casts =[
    'validation_client'=>'boolean'
  ];
  public function mission(){
    return $this->belongsTo(Mission::class,'mission_id');
  }
  public function client(){
    return $this->belongsTo(Utilisateur::class,'client_id');
  }
  public function executant(){
    return $this->belongsTo(Utilisateur::class,'executant_id');
  }
}
