<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\adminRqt;
use App\Models\Administrateur;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Notifications\ResetPasswordNotification;

class adminCtr extends Controller
{
    //Authentification Administrateur

    public function logAdmin(Request $request) {

        $request->validate([
            'matricule' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = Administrateur::where('matricule', $request -> matricule) -> first();
    
        if ($admin && Hash::check( $request -> password, $admin -> Password)) {

            $token = $admin -> createToken('Admin-Connected') -> plainTextToken;
    
            return response() -> json(['admin' => $admin, 'token' => $token]);
        } else {
            
            return response() -> json('Identifiants Incorrects');
        }

    }

    public function addAdmin(Request $request){
       // return response() -> json($request -> hasFile('photo'));
        $request -> validate([
            'nom_prenom' => 'required|string',
            'email' => 'required|email',
            'age' => 'required|integer',
            'photo' => 'nullable|image',
            'role' => 'required|string',
        ]);

        if($request -> hasFile('photo')){

            $ad = Administrateur::create([
                'Nom_Prenom' => $request -> nom_prenom,
                'Email' => $request -> email,
                'Age' => $request -> age,
                'Photo' => $request -> file('photo') -> store('administrateur', 'public'),
                'Role' => $request -> role,
                'Password' => Hash::make(1234),
            ]);
            $ad -> save(); 
        }
        elseif(! $request -> hasFile('photo')){

            $ad = Administrateur::create([
                'Nom_Prenom' => $request -> nom_prenom,
                    'Email' => $request -> email,
                    'Age' => $request -> age,
                    'Role' => $request -> role,
                    'Password' => Hash::make(1234),
            ]);
            $ad -> save(); 

        }
        $userMat = Administrateur::where('Nom_Prenom', $request -> nom_prenom) -> first();
        Mail::raw('Vous avez desormais accès à la plateforme. Voici vous numero matricule : ' .$userMat -> matricule, function ($message) use ($userMat) {
            $message -> to($userMat -> Email)
                    ->subject('Ajout');
        });
    
        return response() -> json(['message' => 'adminsitrateur ajouté'], 200 );

    }

    public function sendAdminAll(Request $request){

        return response() -> json( Administrateur::all()); 
    }

    public function SingleAdmin(Request $request){        

        $admin = Administrateur::find($request -> id);
        
        return response() -> json($admin); 
    }

    public function editAdmin(Request $request){

        $request->validate([
            'Nom_Prenom' => 'required|string',
            'Email' => 'required|email',
            'Age' => 'required|integer',
            'Photo' => 'nullable|image',
        ]);

        if($request -> hasFile('Photo')){
            $admin = Administrateur::find($request -> id);
            $admin -> Nom_Prenom = $request -> Nom_Prenom;
            $admin -> Age = $request -> Age;
            $admin -> Email = $request -> Email;
            $admin -> Photo = $request -> file('Photo') -> store('administrateur', 'public');
            
            $admin -> save();
            return response() -> json('Changements effectués');
        }else{
            $admin = Administrateur::find($request -> id);
            $admin -> Nom_Prenom = $request -> Nom_Prenom;
            $admin -> Age = $request -> Age;
            $admin -> Email = $request -> Email;

            $admin -> save();
            return response() -> json('Changements effectués');
        }    

    }

    public function deleteAdmin(Request $request){

        $admin = Administrateur::find($request -> id);
     
            if($admin){
                $admin->delete();
                return response()->json(['message' => 'L\'administrateur a été supprimé avec succès.']);
                
            }   else{
                return response()->json(['error' => 'L\'article n\'existe pas.'], 404);
            }
    }
    

            



    public function passwordReset(Request $request){

        $request -> validate([
            'id' => 'required|integer',
        ]);

        $admin = Administrateur::find($request -> id);
        $newPassword = '1234';
        $admin -> Password = Hash::make($newPassword);

        Mail::raw('Votre mot de passe a été réinitialisé avec succès. Votre nouveau mot de passe est : ' . $newPassword, function ($message) use ($admin) {
            $message -> to($admin -> Email)
                    ->subject('Mot de passe réinitialisé');
        });

        return response() -> json(['message' => 'Mot de passe changé'], 200);

        
    }



}

