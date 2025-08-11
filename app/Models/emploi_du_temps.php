<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\matiere;

class emploi_du_temps extends Model
{
    use HasFactory;

    protected $fillable = [
        'Jour',
        'annee_d_etude',
        'modules',
        'heure_debut',
        'heure_fin',
    ];

    public function fuckdat(){

        return $this -> hasMany(matiere::class, 'emploi_du_temps_id');
    }
}
