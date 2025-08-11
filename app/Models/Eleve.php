<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticable;
use App\Models\Note;
use App\Models\Module;
use Illuminate\Support\Str;
Use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class Eleve extends Authenticable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'Nom_Prenom',
        'Age',
        'Photo',
        'Email',
        "Password",
        "Annee_d_etude"
    ];

    protected $hidden = [
        "remember_token",
        'password'
    ];

    Public function notes(){
        return $this -> hasMany(Note::class);
    }

    Public function modules(){
        return $this -> belongsToMany(Module::class);
    }

     //Création du matricule lors de la creation
     Protected static function boot(){
        parent::boot();

        static::creating(function($eleve){
            $eleve -> Matricule = self::generateMatricule();
        });
    }

    //Génération du numero matricule

    public static function generateMatricule(){
        do {
            $matricule = strtoupper(Str::random(6));
            }
            while(self::where('Matricule', $matricule) -> exists());

            return $matricule;
    }
}
