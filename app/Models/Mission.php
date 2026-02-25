<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
  protected $fillable = [
    'client_id', 'title', 'description', 'budget_max', 'budget_min', 'date_limit', 'status'
  ];
  public function client(){
    return $this->belongsTo(Utilisateur::class,'client_id');
  }
  public function executant(){
    return $this->belongsTo(Utilisateur::class,'executant_id');
  }
    public function offres(){
    return $this->hasMany(Offre::class);
  }
   public function payements(){
    return $this->hasOne(Payement::class);
  }
   public function conclusions(){
    return $this->hasOne(Conclusion::class);
  }
  

}
