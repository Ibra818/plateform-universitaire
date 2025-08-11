<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\emploi_du_temps;

class matiere extends Model
{
    use HasFactory;

    protected $fillable = [
        'module',
        'heure_debut',
        'heure_fin',
        'professeur_en_charge',
        'emploi_du_temps_id',
    ];


    public function emploi_du_temps(){
       return $this -> belongsTo(emploi_du_temps::class);
    }
}
