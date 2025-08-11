<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\Eleve;
use App\Models\Module;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;

class noteCtr extends Controller
{
    public function sendNote(){

        return response() -> json(Note::all());
    }

    public function getEleveAll(){
        
        return response() -> json(Eleve:all());
    }

    public function sendSingleEleve(Request $request){

      $eleve = Eleve::where('id', $request -> id) -> first () -> Annee_d_etude;

      $module = Module::where('Annee_d_etude', $eleve) -> get();
      return response() -> json($eleve);
    }

    public function singleEtuNotes(Request $request){

        $note = Note::where('eleve_id', $request -> id) -> orderBy('module_nom', 'asc') -> get();

       return response() -> json($note);
    }
    
    

    // Ajout d'une note
    public function addNote(Request $request){
        $module = Module::where('id', $request -> module) -> first() -> nom;
        $note = Note::create([
            'Note' => $request -> note,
            'module_id' => $request -> module,
            'module_nom' => $module,
            'Type' => $request -> Type,
            'eleve_id' => $request -> id,
        ]);

        $note -> save();

        $userMat = Eleve::find($request -> id);
                Mail::raw('Des notes ont été publié: ' .$module.' : '.$request -> note.' note de '.$request -> Type , function ($message) use ($userMat) {
                $message -> to($userMat -> Email)
                    ->subject('Ajout de note');
                });

        return response() -> json(['message' => 'Note ajoutée !'], 200);
    }


    // Suppression de notes
    public function deleteNote(Request $request){
       // return response() -> json($request -> id);
       $note = Note::find($request -> id);
       $note -> delete();

        return response() -> json(['message' => 'Note supprimeée'],200);
    }

    public function getPdf(Request $request){

        $eleve = Eleve::find($request -> id);

        $notes = $eleve -> notes() -> get();


        $pdf = Pdf::loadView('notes', ['notes' => $notes, 'eleve' => $eleve]);

        return response($pdf -> output(),200);

    }
}
