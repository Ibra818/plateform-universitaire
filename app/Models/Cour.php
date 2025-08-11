<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\Commentaire;
use App\Models\Module;

class Cour extends Model
{
    use HasFactory;

    protected $fillable = [
        'Nom',
        'Type',
        'Path',
        'Chapitre',
        'Annee_d_etude',
        'module_id',
        'Prof_Nom',
    ];


    // Relation Eleve-Cour

    public function eleves (){

        return $this -> belongsToMany(Eleve::class);
    }
    // Relation Professuer-cours

    public function modules(){

        return $this -> belongsTo(Module::class);
    }

    public function comments(){

        return $this -> hasMany(Commentaire::class);
     }
}
