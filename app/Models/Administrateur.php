<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticable;
use Illuminate\Support\Str;
Use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Article;
use App\Models\Commentaire;


class Administrateur extends Authenticable
{
    use HasFactory, HasApiTokens, Notifiable;

    protected $fillable = [
        "Nom_Prenom",
        "Age",
        "Email",
        "Photo",
        "Password",
        'Role',
    ];


    public function auteur(){
        
        return $this -> hasMany(Article::class);
     }

     public function AuthorAdmin(){

        return $this -> hasMany(Commentaire::class);
     }

    //Création du matricule lors de la creation

    protected static function boot(){
        parent::boot();

        static::creating(function($admin){
            $admin -> Matricule = self::generateMatricule();
        });
    }

    //Géneration du numero Matricule

    public static function generateMatricule(){
        do {
            $matricule = strtoupper(Str::random(6));
            }
            while(self::where('Matricule', $matricule) -> exists());

            return $matricule;
    }
}
