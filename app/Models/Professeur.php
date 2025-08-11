<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticable;
use App\Models\Module;
use Illuminate\Support\Str;
Use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Professeur extends Authenticable
{
    use HasFactory, HasApiTokens, Notifiable;

    protected $fillable = [
        'Nom_Prenom',
        'Age',
        'Email',
        'Password',
        'Photo',
    ];

    protected $hidden = [
        "remember_token"
    ];

    public function cour(){
        return $this -> hasMany(Module::class);
    }



     //Création du matricule lors de la creation
     Protected static function boot(){
        parent::boot();

        static::creating(function($Prof){
            $Prof -> Matricule = self::generateMatricule();
        });
    }

    //Géneration du numero matricule

    public static function generateMatricule(){
        do {
            $matricule = strtoupper(Str::random(6));
            }
            while(self::where('Matricule', $matricule) -> exists());

            return $matricule;
    }
}
