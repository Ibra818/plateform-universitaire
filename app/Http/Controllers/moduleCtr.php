<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\Professeur;
use App\Models\Eleve;

class moduleCtr extends Controller
{
    public function addModule(Request $request){
        $prof = Professeur::find($request -> prof);
      
        $module = Module::create([
            'nom' => $request -> nom,
            'Annee_d_etude' => $request -> annee,
            'professeur_id' => $request -> prof,
            'prof_nom' => $prof -> Nom_Prenom,

        ]);

        $module -> save();
        return response() -> json('Module ajouté !');
    }

    public function sendModuleAll(Request $request){
        $eleve = $eleve = Eleve::where('id', $request -> id) -> first() -> Annee_d_etude;

        $module = Module::where('Annee_d_etude', $eleve) -> get();
        return response() -> json($module);
    }

    public function sendModules(Request $request){

        $module = Module::all();
        return response() -> json($module);
        
    }

    public function deleteModule(Request $request){
        // return response() -> json($request -> id);
        $note = Module::find($request -> id);
        $note -> delete();
 
         return response() -> json(['message' => 'Module supprimeé'],200);
     }

    public function nbreModule(){

        return response() -> json(Module::all() -> count());
    }
 }

