<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cour;
use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\Article;
use App\Models\Administrateur;
use App\Models\Reply;

class Commentaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'Commentaire',
        'auteur',
        'cour_id',
        'article_id',
    ];

    public function comments(){

       return $this -> belongsTo(Cour::class);
    }

    public function commentsArt(){

      return $this -> belongsTo(Article::class);
   }
    
    public function AuthorEleve(){

        return $this -> belongsTo(Eleve::class);
     }

     public function AuthorProf(){

        return $this -> belongsTo(Professeur::class);
     }
     public function reply(){

      return $this -> hasMany(Reply::class);
   }
    
}
