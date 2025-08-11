<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\eleveRqt;
use App\Models\Eleve;
use Illuminate\Support\Facades\Hash;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Support\Facades\Mail;


class eleveCtr extends Controller
{
    // Authentificateur des eleves
    public function logEleve(eleveRqt $request){

        $request -> validate([
            'matricule' => 'required|string',
            'password' => 'required|string',
        ]);

       $eleve = Eleve::where('matricule', $request -> matricule) -> first();

        if( $eleve && Hash::check($request -> password, $eleve -> Password)){

            $token = $eleve -> createToken('Eleve-Connected') -> plainTextToken;

            return response() -> json(['eleve' => $eleve, 'token' => $token]);

        }else{
                return response() -> json('Identifiants Incorrects');
            }            

        }

        public function sendEleve(Request $request){
            $request -> validate([
                'recherche' => 'required|string',

            ]);

            $query = $request -> input('recherche');
            
            if($request -> filled('recherche')){                

                $results = Eleve::where('nom', 'LIKE', "%{$query}%")
                    ->orWhere('prenom', 'LIKE', "%{$query}%")
                    ->orWhere('age', 'LIKE', "%{$query}%")
                    ->orWhere('Annee_d_etude', 'LIKE', "%{$query}%")
                    ->orWhere('matricule', 'LIKE', "%{$query}%") -> get();

                return response() -> json($results);
                
            }
        
        }

        public function sendEleveAll(){

                return response() -> json(Eleve::all());
                
        }

        public function addEleve(Request $request){
           $request -> validate([
                'nom_prenom' => 'required|string',
                'photo' => 'nullable|image',
                'age' => 'required|string',
                'email' => 'required|email',
                'annee' => 'required|string',
            ]);
            if($request -> hasFile('photo')){
                $eleve = Eleve::create([
                    'Nom_Prenom' => $request -> nom_prenom,
                    'Photo' => $request -> file('photo') -> store('etudiant', 'public'),
                    'Age' => $request -> age,
                    'Email' => $request -> email,
                    'Password' => Hash::make('1234'),
                    'Annee_d_etude' => $request -> annee,
                ]);
                $eleve -> save();

                $userMat = Eleve::where('Nom_Prenom', $request -> nom_prenom) -> first();
                Mail::raw('Vous avez desormais accès à la plateforme. Voici vous numero matricule : ' .$userMat -> Matricule, function ($message) use ($userMat) {
                $message -> to($userMat -> Email)
                    ->subject('Inscription-Etudiant');
                });
                return response() -> json('Etudiant sauvegardé !');
            }
            
        }

        public function SingleEtudiant(Request $request){
            $eleve = Eleve::find($request -> id);
            return response() -> json($eleve);
        }

        public function editEleve(Request $request){
          //  return response() -> json($request);
            $request -> validate([
                'Nom_Prenom' => 'required|string',
                'Age' => 'required|string',
                'Annee_d_etude' => 'required|string',
                'Photo' => 'nullable|image',
                'Email' => 'required|email',

            ]);
            if($request -> hasFile('Photo')){
                $eleve = Eleve::find($request -> id);
                $eleve -> Nom_Prenom = $request -> Nom_Prenom;
                $eleve -> Age = $request -> Age;
                $eleve -> Email = $request -> Email;
                $eleve -> Annee_d_etude = $request -> Annee_d_etude;
                $eleve -> Photo = $request -> file('Photo') -> store('etudiant', 'public');
                
                $eleve -> save();
                return response() -> json('Changements effectués');
            }else{
                $eleve = Eleve::find($request -> id);
                $eleve -> Nom_Prenom = $request -> Nom_Prenom;
                $eleve -> Age = $request -> Age;
                $eleve -> Email = $request -> Email;
                $eleve -> Annee_d_etude = $request -> Annee_d_etude;

                $eleve -> save();
                return response() -> json('Changements effectués');
            }

        }
        
        public function deleteEtu(Request $request){

            $eleve = Eleve::find($request -> id);
     
            if (!$eleve) {
                return response()->json(['error' => 'L\'article n\'existe pas.'], 404);
            }    
    
            // Supprimer l'etudiant
            try {
                    $eleve->delete();
                    return response()->json(['message' => 'L\'etudiant a été supprimé avec succès.']);
                }   catch (\Exception $e) {
                    return response()->json(['error' => 'Erreur lors de la suppression de l\'etudiant.'], 500);
                }
            }

        public function passwordReset(Request $request){

            $eleve = Eleve::find($request -> id);
            //return response() -> json($eleve);
            $newPassword = '1234';
            $eleve -> Password = Hash::make($newPassword);

            Mail::raw('Votre mot de passe a été réinitialisé avec succès. Votre nouveau mot de passe est : ' . $newPassword, function ($message) use ($eleve) {
                $message->to($eleve->Email)
                        ->subject('Mot de passe réinitialisé');
            });
        
            //$eleve -> notify(new ResetPasswordNotification());
            return response() -> json(['message' => 'Mot de passe réinitialisé !'], 200);

            
        }
        
        public function nbreEtudiant(){
            return response() -> json(Eleve::all() -> count());
        }
}

