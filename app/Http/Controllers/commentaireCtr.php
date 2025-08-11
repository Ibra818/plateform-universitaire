<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commentaire;
use App\Models\Cour;
use App\Models\Administrateur;
use App\Models\Article;
use App\Http\Requests\artRqt;

class commentaireCtr extends Controller
{
    public function addComments(Request $request){

        $comment = Commentaire::create([
            'Commentaire' => $request -> commentaire,
            'cour_id' => $request -> cour_id,
            'auteur' => $request -> user() -> Nom_Prenom,            
        ]);
            $comment -> save();

        return response() -> json($comment);
    }

    public function addCommentsArticle(Request $request){
        $comment = Commentaire::create([
            'Commentaire' => $request -> commentaire,
            'article_id' => $request -> id,
            'auteur' => $request -> user() -> Nom_Prenom,            
        ]);
            $comment -> save();

        return response() -> json($comment);
    }

    public function sendCommentsCour(Request $request){
        
        $cour = Cour::find( $request -> id);

        $comments = $cour -> comments() -> get();

            return response() -> json($comments);
    }
        //$comment = Commentaire::where();

        public function sendCommentsArticle(Request $request){

                $art = Article::find( $request -> id);
            
            $comments = $art -> comments() -> get();

            if($comments -> isEmpty()){

                return response() -> json(['Pas de commentaire pour cet article'],404);
            }
    
            return response() -> json($comments);
        }

        public function deleteComments(Request $request){
        
            $comment = Commentaire::find($request -> id);
    
            if($request -> user() -> Nom_Prenom === $comment -> auteur){
                $comment -> delete();
                return response() -> json('Commantaire supprimée', 200); 
            }
                 
            return response() -> json('Vous n\'êtes pas autorisé à faire cette réquete');
    
            
        }

        
    }
