<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Commentaire;
use App\Models\Administrateur;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'contenu',
        'photo',
        'Lu',
        'document',
        'administrateur_id',
    ];

    public function comments(){

        return $this -> hasMany(Commentaire::class);
     }

     public function Author(){

        return $this -> belongsTo(Administrateur::class);
     }
    
}
