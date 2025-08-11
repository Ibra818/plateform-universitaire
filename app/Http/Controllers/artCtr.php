<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Administrateur;
use App\Models\Professeur;
use App\Models\Eleve;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\artRqt;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class artCtr extends Controller
{
    public function sendArt(){
                     
        return response() -> json(Article::orderBy('id', 'desc') -> get());
    }

    public function sendSingleArt(Request $request){

        $request -> validate([
            'id' => 'required|integer',
        ]);
        $art = Article::find($request -> id);
        $art -> Lu += 1 ;
        $art -> save();

        return response() -> json($art);
    }
 
    //Ajout d'articles
    public function addArt(Request $request){

        $request -> validate([
            'titre' => 'required|string',
            'contenu' => 'required',
            'photo' => 'nullable|image',
            'document' => 'nullable',
        ]);

        if ($request -> hasFile('photo') && $request -> hasFile('document')){
            $imagePath = 
            $art = Article::create([
                'titre' => $request -> titre,
                'contenu' => $request -> contenu,
                'photo' => $request -> file('photo') -> store('images', 'public'),
                'document' => $request -> file('document') -> store('document', 'public'),
                'administrateur_id' => $request -> user() -> id,
            ]);  
            

            $eleves = Eleve::all();
            foreach($eleves as $eleve){

                Mail::raw('Un nouvel article a été publié  ', function ($message) use ($eleve) {
                    $message->to($eleve->Email)
                            ->subject('Article pulié');
                });
            
            }

            $profs = Professeur::all();
            foreach($profs as $prof){

                Mail::raw('Un nouvel article a été publié  ', function ($message) use ($prof) {
                    $message->to($prof->Email)
                            ->subject('Article pulié');
                });
            
            }

            $admins = Administrateur::all();
            foreach($admins as $admin){

                Mail::raw('Un nouvel article a été publié  ', function ($message) use ($admin) {
                    $message->to($admin->Email)
                            ->subject('Article pulié');
                });
            
            }
            $art -> save();
            return response() -> json("Article sauvegardé", 200);      

        }elseif($request -> hasFile('photo') && ! $request -> hasFile('document') ){ 

                $imagePath = $request -> file('photo') -> store('images', 'public');
                $art = Article::create([
                    'titre' => $request -> titre,
                    'contenu' => $request -> contenu,
                    'photo' => $imagePath,
                    'administrateur_id' => $request -> user() -> id,
                ]);  

                $eleves = Eleve::all();
            foreach($eleves as $eleve){

                Mail::raw('Un nouvel article a été publié  ', function ($message) use ($eleve) {
                    $message->to($eleve->Email)
                            ->subject('Article pulié');
                });
                $art -> save();
            }

            $profs = Professeur::all();
            foreach($profs as $prof){

                Mail::raw('Un nouvel article a été publié  ', function ($message) use ($prof) {
                    $message->to($prof->Email)
                            ->subject('Article pulié');
                });
            
            }

            $admins = Administrateur::all();
            foreach($admins as $admin){

                Mail::raw('Un nouvel article a été publié  ', function ($message) use ($admin) {
                    $message->to($admin->Email)
                            ->subject('Article pulié');
                });
            
            }
                $art -> save();
                return response() -> json("Article sauvegardé", 200);     
           
        }
        elseif( ! $request -> hasFile('photo') && ! $request -> hasFile('document')){ 

            $art = Article::create([
                'titre' => $request -> titre,
                'contenu' => $request -> contenu,
                'photo' => 'images',
                'administrateur_id' => $request -> user() -> id,
            ]);
            

            $eleves = Eleve::all();
            foreach($eleves as $eleve){

                Mail::raw('Un nouvel article a été publié  ', function ($message) use ($eleve) {
                    $message->to($eleve->Email)
                            ->subject('Article pulié');
                });
            
            }

            $profs = Professeur::all();
            foreach($profs as $prof){

                Mail::raw('Un nouvel article a été publié  ', function ($message) use ($prof) {
                    $message->to($prof->Email)
                            ->subject('Article pulié');
                });
            
            }

            $admins = Administrateur::all();
            foreach($admins as $admin){

                Mail::raw('Un nouvel article a été publié  ', function ($message) use ($admin) {
                    $message->to($admin->Email)
                            ->subject('Article pulié');
                });
            
            }

            $art -> save();
            return response() -> json('Article sauvegardé', 200);
        }

        return reponse() -> json('Verifié que tout les champs sont rempli', 403);
    
    }

    public function editArt(Request $request){
        
        if($request -> hasFile('photo') && $request -> hasFile('document')){
            $art = Article::find($request -> id);
            $art -> titre = $request -> titre;
            $art -> contenu = $request -> contenu;
            $art -> photo = $request -> file('photo') -> store('image', 'public');
            $art -> document = $request -> file('document') -> store('document', 'public');
            $art -> save();
            return response() -> json('Article Modifié');
        }
        elseif( $request -> hasFile('photo') && ! $request -> hasFile('document')){

            $art = Article::find($request -> id);
            $art -> titre = $request -> titre;
            $art -> contenu = $request -> contenu;
            $art -> photo = $request -> file('photo') -> store('image', 'public');
            $art -> save();

             return response() -> json('Article Modifié');
        }
        elseif(! $request -> hasFile('photo') && ! $request -> hasFile('document')){
            $art = Article::find($request -> id);
            $art -> titre = $request -> titre;
            $art -> contenu = $request -> contenu;
            $art -> save();

             return response() -> json('Article Modifié');
        }
            return response() -> json(['Echec de la modification'], 404);
        }
        

    // Suppression l'article
    public function deleteArt(Request $request){

        $article = Article::find($request -> id);
 
        if (!$article) {

            return response()->json(['error' => 'L\'article n\'existe pas.'], 404);
        }    

       

        try {
                $article -> delete();

                return response()->json(['message' => 'L\'article a été supprimé avec succès.']);

            }   catch (\Exception $e) {

                return response()->json(['error' => 'Erreur lors de la suppression de l\'article.'], 500);
            }
        }


    public function detailArt(Request $request){
       
        $art = Article::find($request -> id);

        return response() -> json($art);
    }

    public function mostReadenArt(){

        $art = Article::orderBy('id', 'desc') ->take(4) ->get();

        return response() -> json($art);
    }

}
