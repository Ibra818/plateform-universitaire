<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reply;
use App\Models\Commentaire;

class replyCtr extends Controller
{
    public function addReplies(Request $request){
        $reply = Reply::create([
            'contenu' => $request -> reply,
            'commentaire_id' => $request -> comment_id,
            'auteur' => $request -> user() -> Nom_Prenom, 
        ]);

        $reply -> save();

        return response() -> json(['Reponse sauvegardée'], 200);
    }

    

    public function sendReplies(Request $request){
        //return response() -> json($request -> id);
        
        $comment = Commentaire::where('id', $request -> id) -> first();

        $reply = $comment -> reply() -> get();

        return response() -> json($reply);
    }

    public function deleteReplies(Request $request){
        
        $reply = Reply::find($request -> id);

        if($request -> user() -> Nom_Prenom === $reply -> auteur){
            $reply -> delete();
            return response() -> json('Reponse supprimée', 200); 
        }
             
        return response() -> json('Vous n\'êtes pas autorisé à faire cette réquete');

        
    }
}
 