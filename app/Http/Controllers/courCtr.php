<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Cour;
use App\Models\Module;
use App\Models\Eleve;


class courCtr extends Controller
{

    public function sendCourAll(){

        return response() -> json(Cour::all());
    }
    
    public function sendCourL1(){

        return response() -> json(Cour::where('Annee_d_etude', 'L1') -> get());
    }

    public function sendCourL2(){

        return response() -> json(Cour::where('Annee_d_etude', 'L2') -> get());
    }

    public function sendCourL3(){

        return response() -> json(Cour::where('Annee_d_etude', 'L3') -> get());
    }

    public function sendSingleCour(Request $request){

        $cour = Cour::where('id', $request -> id) -> first();

        return response() -> json($cour);
    }

    public function addCour(Request $request){
        $module = Module::find($request -> nom);

        if($request -> hasFile('Path')){
            
            $filepah = $request -> file('Path') -> store('cours', 'public');
    
            $cour = Cour::create([
                'Nom' =>  $module -> nom,
                'Type' => $request -> type,
                'Path' => $filepah,
                'Chapitre' => $request -> Chapitre,
                'Annee_d_etude' => $request -> annee,
                'module_id' => $request -> nom,
                'Prof_Nom' =>  $module -> professeur() -> first() -> Nom_Prenom,
            
            ]);
            $cour -> save();

            $eleves = Eleve::where('Annee_d_etude', $request -> annee) -> get();
            foreach($eleves as $eleve){

                Mail::raw('Un nouveau cour a été publié  ', function ($message) use ($eleve) {
                    $message->to($eleve->Email)
                            ->subject('Cour pulié');
                });
            
            }
                  

            return response() -> json('Cour Ajouté !');

        }else{

            return response() -> json(['message' =>'Verifier que les entrées correspondent aux types'], 404);
        } 

    }


    public function editCour(Request $request){
        
       $cour = Cour::find($request -> id);
       $cour -> nom = $request -> nom;
       $cour -> Type = $request -> Type;
       $cour -> Path = $request -> Path;
       $cour -> Annee_d_etude = $request -> annee;

       $cour ->save();

        return response() -> json('Cour modifié');

    }

    public function deleteCour(Request $request){

        $cour = Cour::find($request -> id);
        $cour -> delete();

        return response() -> json('Cour supprimé');

    }
}
