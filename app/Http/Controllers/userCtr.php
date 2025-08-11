<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class userCtr extends Controller
{
    /*public function logUser(Request $request) {

        $user = User::where('email', $request -> matricule) -> first();
    
        if ($user &&  $request -> password === $user -> password) {

            $token = $user -> createToken('Admin-Connected') -> plainTextToken;
    
            return response()->json(['admin' => $user, 'token' => $token]);
        } else {
            
            return response()->json(['message' => 'Non connecté'], 401);
        }
    }*/

     public function addUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string',
            'confirmPassword' => 'required|string',
        ]);

        try {
            if ($request->password === $request->confirmPassword) {
                $user = User::create([
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                ]);
                return response()->json(['message' => 'Utilisateur créé avec succès !'], 200);
            }

            return response()->json(['error' => 'Les mots de passe ne correspondent pas.'], 400);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Erreur lors de la création.', 'details' => $e->getMessage()], 500);
        }
    }


    function log(Request $request){

        $request -> validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        
        try{
            $user = User::where('email', $request -> email) -> first();

            if($user && Hash::check($request -> password, $user->password)){
                $token = $user -> createToken('user') -> plainTextToken;
                return response() -> json(['token' => $token, 'user' => $user], 200);
            }

            return response()->json(['error' => 'Identifiants incorrects.'], 401);
            
        }catch(\Throwable $e){
            return response() -> json(['error' => $e->getMessage()], 404);
    }

    }
}
