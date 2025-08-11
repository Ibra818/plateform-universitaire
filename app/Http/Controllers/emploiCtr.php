<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\emploi_du_temps;
use Carbon\Carbon;
use App\Models\matiere;
use App\Models\Module;

class emploiCtr extends Controller
{
    public function sendPlanning(Request $request){

        return response() -> json(emploi_du_temps::all());
    }

    public function addPlanning(Request $request){
        $request -> validate([
            'jour' => 'required|string',
            'annee' => 'required|string',
            'modules' => 'required|string',
            'heure_debut' => 'required|integer',
            'heure_fin' => 'required|integer',
        ]);

        $module = Module::where('nom', $request -> modules) -> first();

        $jour = emploi_du_temps::where('Jour', $request -> jour) -> where('annee_d_etude', $request -> annee) -> first();
        if($jour){
            $heure_debut = matiere::where('heure_debut', $request -> heure_debut) -> where('emploi_du_temps_id', $jour -> id) -> first();
            if($heure_debut){                
                    $heure_debut -> module = $request -> modules;
                    $heure_debut -> heure_debut = $request -> heure_debut;
                    $heure_debut -> heure_fin = $request -> heure_fin;
                    $heure_debut -> professeur_en_charge = $module -> prof_nom;
                    $heure_debut -> emploi_du_temps_id = $jour -> id;
                $heure_debut -> save();
            } else{
                $matiere = matiere::create([
                    'module' => $request -> modules,
                    'heure_debut' => $request -> heure_debut,
                    'heure_fin' => $request -> heure_fin,
                    'professeur_en_charge' => $module -> prof_nom,
                    'emploi_du_temps_id' => $jour -> id,
                ]);
                $matiere -> save();
            }
            } else{

                $planning = emploi_du_temps::create([
                'Jour' => $request -> jour,
                'annee_d_etude' => $request -> annee,
                'filiere' => '',
                ]);
                $planning -> save();

                $heure_debut = emploi_du_temps::where('Jour', $planning -> jour) -> with('fuckdat') -> first() -> fuckdat;
                    if($heure_debut){                
                            $heure_debut -> module = $request -> modules;
                            $heure_debut -> heure_debut = $request -> heure_debut;
                            $heure_debut -> heure_fin = $request -> heure_fin;
                    $heure_debut -> professeur_en_charge = $module -> prof_nom;
                            $heure_debut -> emploi_du_temps_id = $planning -> id;
                        $heure_debut -> save();
                    }else{

                        $matiere = matiere::create([
                            'module' => $request -> modules,
                            'heure_debut' => $request -> heure_debut,
                            'heure_fin' => $request -> heure_fin,
                            'professeur_en_charge' => $module -> prof_nom,
                            'emploi_du_temps_id' => $jour -> id,
                        ]);
                        $matiere -> save();
                    }

        }            

        return response() -> json(emploi_du_temps::all());
    }

    public function timeTableL1(Request $request){
        
        $timetable = emploi_du_temps::where('annee_d_etude', 'L1') -> get();

        return response() -> json($timetable);
    }

    public function lundiL1(){

        $lundi = emploi_du_temps::where('annee_d_etude', 'L1') -> where('Jour', 'Lundi') -> with('fuckdat')
        -> orderBy('heure_debut', 'asc') 
        -> first() 
        -> fuckdat;

        if($lundi){
            return response() -> json($lundi);
        }else{
            return response() -> json(['Pas de cours prévu pour cette date'], 402);
        }
    }

    public function mardiL1(){
        
        $mardi = emploi_du_temps::where('annee_d_etude', 'L1') -> where('Jour', 'Mardi') -> with('fuckdat')
        -> orderBy('heure_debut', 'asc') 
        -> first() 
        -> fuckdat;

        if($mardi){
            return response() -> json($mardi);
        }else{
            return response() -> json(['Pas de cours prévu pour cette date'], 402);
        }
    }

    public function mercrediL1(){

        $mercredi = emploi_du_temps::where('annee_d_etude', 'L1') -> where('Jour', 'Mercredi') -> with('fuckdat')
        -> orderBy('heure_debut', 'asc') 
        -> first() 
        -> fuckdat;

        if($mercredi){
            return response() -> json($mercredi);
        }else{
            return response() -> json(['Pas de cours prévu pour cette date'], 402);
        }
    }

    public function jeudiL1(){

        $jeudi = emploi_du_temps::where('annee_d_etude', 'L1') -> where('Jour', 'Jeudi') -> with('fuckdat')
        -> orderBy('heure_debut', 'asc') 
        -> first() 
        -> fuckdat;

        if($jeudi){
            return response() -> json($jeudi);
        }else{
            return response() -> json(['Pas de cours prévu pour cette date'], 402);
        }
    }

    public function vendrediL1(){

        $vendredi = emploi_du_temps::where('annee_d_etude', 'L1') -> where('Jour', 'Vendredi') -> with('fuckdat')
        -> orderBy('heure_debut', 'asc') 
        -> first() 
        -> fuckdat;

        if($vendredi){
            return response() -> json($vendredi);
        }else{
            return response() -> json(['Pas de cours prévu pour cette date'], 402);
        }
    }  
    
    public function samediL1(){

        $samedi = emploi_du_temps::where('annee_d_etude', 'L1') -> where('Jour', 'Samedi') -> with('fuckdat')
        -> orderBy('heure_debut', 'asc') 
        -> first() 
        -> fuckdat;

        if($samedi){
            return response() -> json($samedi);
        }else{
            return response() -> json(['Pas de cours prévu pour cette date'], 402);
        }
    }
}
