<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cour;
use App\Models\Note;
use App\Models\Professeur;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'Annee_d_etude',
        'professeur_id',
        'prof_nom',
    ];

    public function professeur(){
        return $this -> belongsTo(Professeur::class);
    }

    public function Note(){
        return $this -> hasMany(Note::class);
    }
}
