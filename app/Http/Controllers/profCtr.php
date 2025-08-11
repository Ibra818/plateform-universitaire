<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Professeur;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\profRqt;
use Illuminate\Support\Facades\Mail;

class profCtr extends Controller
{
    public function logProf(Request $request){

       $prof = Professeur::all();
       $profmat = Professeur::where('matricule', $request -> matricule) -> first();


        if($profmat && Hash::check($request -> password, $profmat -> Password) ){

            $token = $profmat -> createToken('Prof-Connected') -> plainTextToken;

            return response() -> json(['prof' => "Professeur", 'token' => $token], 200);

        }else{

                return response() -> json(['message' => 'Non connecté'], 401);
            }
    }

    public function addProf(Request $request){
        if($request -> hasFile('photo')){

            $prof = Professeur::create([
                'Nom_Prenom' => $request -> nom_prenom,
                'Age' => $request -> age,
                'Email' => $request -> email,
                'Password' => Hash::make('1234'),
                'Photo' => $request -> file('photo') -> store('professeurs', 'public'),
            ]);

            $prof -> save();

            $userMat = Professeur::where('Nom_Prenom', $request -> nom_prenom) -> first();
            Mail::raw('Vous avez desormais accès à la plateforme. Voici vous numero matricule : ' .$userMat -> matricule, function ($message) use ($userMat) {
            $message -> to($userMat -> Email)
                    ->subject('Ajout-Professeur');
        });

            return response() -> json(['message' => 'Professeur ajouté'], 200);

        }else{

            return response() -> json(['message' => 'Missing entries'], 401);
        }
        
    }

    public function sendProfAll(){

        return response() -> json(Professeur::all());
    }

    public function singleProf(Request $request){

        $prof = Professeur::find($request -> id);

        return response() -> json($prof);
    }

    public function editProf(Request $request){
        
        //return response() -> json($request );
        //$request -> validate([]);
        if($request -> hasFile('Photo')){
            $prof = Professeur::find($request -> id);
            $prof -> Nom = $request -> Nom;
            $prof -> Prenom = $request -> Prenom;
            $prof -> Age = $request -> Age;
            $prof -> Email = $request -> Email;
            $prof -> Photo = $request -> file('Photo') -> store('professeurs', 'public');
            
            $eleve -> save();
            return response() -> json('Changements effectués');

        }else{
            $prof = Professeur::find($request -> id);
            $prof -> Nom = $request -> Nom;
            $prof -> Prenom = $request -> Prenom;
            $prof -> Age = $request -> Age;
            $prof -> Email = $request -> Email; 
            
            $eleve -> save();
            return response() -> json('Changements effectués');
        }

    }

    public function deleteProf(Request $request){
        // Vérifier si l'article existe

        $prof = Professeur::find($request -> id);
 
        if (!$prof) {
            return response()->json(['error' => 'L\'article n\'existe pas.'], 404);
        }    

        // Supprimer le professeur
        try {
                $prof->delete();
                return response()->json(['message' => 'Le professeur supprimé avec succès.']);
            }   catch (\Exception $e) {
                return response()->json(['error' => 'Erreur lors de la suppression du professeur.'], 500);
            }
        }

        public function passwordReset(Request $request){

            $prof = Professeur::find($request -> id);
            //return response() -> json($eleve);
            $newPassword = '1234';
            $prof -> Password = Hash::make($newPassword);

            Mail::raw('Votre mot de passe a été réinitialisé avec succès. Votre nouveau mot de passe est : ' . $newPassword, function ($message) use ($prof) {
                $message->to($prof->Email)
                        ->subject('Mot de passe réinitialisé');
            });
        
            //$eleve -> notify(new ResetPasswordNotification());
            return response() -> json(['message' => 'Mot de passe réinitialisé !'], 200);

            
        }

        public function searchProf(Request $request){
            if($request -> validate([])){}

            $query = $request -> input('recherche');
            
            if($request -> filled('recherche')){                

                $results = Professeur::where('Nom_Prenom', 'LIKE', "%{$query}%")
                    ->orWhere('age', 'LIKE', "%{$query}%")
                    ->orWhere('Age', 'LIKE', "%{$query}%")
                    ->orWhere('matricule', 'LIKE', "%{$query}%") -> get();

                return response() -> json($results);
                
            }
        
        }

        public function nbreProf(){
            return response() -> json(Professeur::all() -> count());
        }
}
