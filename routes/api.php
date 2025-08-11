<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\adminCtr;
use App\Http\Controllers\profCtr;
use App\Http\Controllers\eleveCtr;
use App\Http\Controllers\artCtr;
use App\Http\Controllers\commentaireCtr;
use App\Http\Controllers\replyCtr;
use App\Http\Controllers\moduleCtr;
use App\Http\Controllers\noteCtr;
use App\Http\Controllers\courCtr;
use App\Http\Controllers\emploiCtr;
use App\Models\Administrateur;
use App\Models\Professeur;
use App\Models\Eleve;
use App\Notifications\ResetPasswordNotification;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware(['auth:sanctum']) -> group(function (){

    Route::get('/mostreadenart', [artCtr::class, 'mostReadenArt']);
    Route::get('/articles', [artCtr::class, 'sendArt']);
    Route::get('/cour/L1', [courCtr::class, 'sendCourL1']);
    Route::get('/cour/L2', [courCtr::class, 'sendCourL2']);
    Route::get('/cour/L3', [courCtr::class, 'sendCourL3']);
    Route::get('/cour/{id}',[courCtr::class, 'sendSingleCour']);
    Route::get('/nbre/etudiant', [eleveCtr::class, 'nbreEtudiant']);
    Route::get('/nbre/module', [moduleCtr::class, 'nbreModule']);
    Route::get('/nbre/prof', [profCtr::class, 'nbreProf']);
    Route::get('/send/single-etudiant/notes/{id}', [noteCtr::Class, 'singleEtuNotes']);
    Route::get('/singleEtudiant/{id}', [eleveCtr::class, 'singleEtudiant']);
    Route::get('/getPdf/{id}', [noteCtr::Class, 'getPdf']);
    Route::get('/send/timetable', [emploiCtr::class, 'timeTableL1']);
    Route::get('send/lundi', [emploiCtr::class, 'lundiL1']);
    Route::get('send/mardi', [emploiCtr::class, 'mardiL1']);
    Route::get('send/mercredi', [emploiCtr::class, 'mercrediL1']);
    Route::get('send/jeudi', [emploiCtr::class, 'jeudiL1']);
    Route::get('send/vendredi', [emploiCtr::class, 'vendrediL1']);
    Route::get('send/samedi', [emploiCtr::class, 'samediL1']);
    Route::get('/userconnected', function(Request $request){

        return response() -> json($request ->user());
    });

    Route::post('/send/commentsArticle', [commentaireCtr::Class, 'sendCommentsArticle']);
    Route::post('/add/commentsArticle/{id}', [commentaireCtr::Class, 'addCommentsArticle']);
    Route::post('/send/replies', [replyCtr::Class, 'sendReplies']);
    Route::post('/add/comment/replies', [replyCtr::class, 'addReplies']);
    Route::post('/send/comments', [commentaireCtr::class, 'sendCommentsCour']);
    Route::post('/add/comments', [commentaireCtr::class, 'addComments']);
    Route::post('/changepassword', function(Request $request){

        if($request -> user() instanceof Administrateur){

            $admin = Administrateur::find($request -> user() -> id);

            if(Hash::check($request -> password, $admin -> Password) && $request -> New_Password === $request -> confirm){
                $admin -> Password = Hash::make($request -> New_Password);
                $admin -> save();
                return response() -> json('Mot de password modifié');
            }else{
                return response() -> json('Nous n\'avons pas pu modifier le mot de passe');
            }
        }

        if($request -> user() instanceof Professeur){

            $prof = Professeur::find($request -> user() -> id);

            if(Hash::check($request -> password, $prof -> Password) && $request -> New_Password === $request -> confirm){
                $prof -> Password = Hash::make($request -> New_Password);
                $prof -> save();
                return response() -> json('Mot de password modifié');
            }else{
                return response() -> json('Nous n\'avons pas pu modifier le mot de passe');
            }
        }

        if($request -> user() instanceof Eleve){

            $eleve = Eleve::find($request -> user() -> id);

            if(Hash::check($request -> password, $eleve -> Password) && $request -> New_Password === $request -> confirm){
                $eleve -> Password = Hash::make($request -> New_Password);
                $eleve -> save();
                return response() -> json('Mot de password modifié');
            }else{
                return response() -> json('Nous n\'avons pas pu modifier le mot de passe');
            }
        }        
    });
    
    Route::delete('/delete/replies/{id}', [replyCtr::class, 'deleteReplies']);
    Route::delete('/delete/comment/{id}', [commentaireCtr::class, 'deleteComments']);
});

Route::middleware(['auth:sanctum', 'onDelete']) -> group(function() {

    
    Route::get('/reset/elevepassword/{id}',[eleveCtr::class, 'passwordReset']);
        
      
    Route::get('/all/prof', [profCtr::class, 'sendProfAll']);
    Route::get('/singleProf/{id}', [profCtr::class, 'singleProf']);
    Route::get('/reset/profpassword/{id}', [profCtr::class, 'passwordReset']);

    Route::post('/art', [artCtr::class, 'addArt']);
    Route::post('/add/eleve', [eleveCtr::class, 'addEleve']);
    Route::post('/add/emploidutemps', [emploiCtr::class, 'addPlanning']);
    Route::post('/prof', [profCtr::class, 'searchProf']);
    Route::post('/add/prof', [profCtr::Class, 'addProf']);
    Route::post('/edit/prof/{id}', [profCtr::Class, 'editProf']);
    Route::post('/edit/eleve/{id}', [eleveCtr::Class, 'editEleve']);
    Route::post('/add/module', [moduleCtr::class, 'addModule']);

    Route::delete('/delete/art/{id}', [artCtr::class, 'deleteArt']);
    Route::delete('/delete/eleve/{id}', [eleveCtr::class, 'deleteEtu']);
    Route::delete('/delete/prof/{id}', [profCtr::class, 'deleteProf']);
    Route::delete('/delete/module/{id}', [moduleCtr::class, 'deleteModule']);
});

Route::middleware(['auth:sanctum', 'profadmin']) -> group(function (){

    Route::get('/eleve/all', [eleveCtr::class, 'sendEleveAll']);
    Route::get('/module/all/{id}', [moduleCtr::Class, 'sendModuleAll']);
    Route::get('/modules', [moduleCtr::class, 'sendModules']);

    Route::post('/add/notes/{id}', [noteCtr::class, 'addNote']);
    Route::post('/eleve', [eleveCtr::class, 'sendEleve']);
    Route::post('/cour', [courCtr::Class, 'addCour']);

    Route::delete('/delete/notes/{id}', [noteCtr::class, 'deleteNote']);
    Route::delete('/delete/cour/{id}', [courCtr::Class, 'deleteCour']);
});

Route::middleware(['auth:sanctum', 'superadmin']) ->group(function(){

    Route::get('/send/admin/all', [adminCtr::class, 'sendAdminAll']);
    Route::get('/reset/adminpassword/{id}', [adminCtr::class, 'passwordReset']);
    Route::get('/singleadmin/{id}', [adminCtr::class, 'SingleAdmin']);

    Route::post('/add/admin', [adminCtr::Class, 'addAdmin']);
    Route::post('/edit/admin/{id}', [adminCtr::class, 'editAdmin']);

    Route::delete('/delete/admin/{id}', [adminCtr::class, 'deleteAdmin']);
});

Route::post('login/admin', [adminCtr::class, 'logAdmin']);
Route::post('login/prof', [profCtr::class, 'logProf']);
Route::post('login/eleve', [eleveCtr::class, 'logEleve']);
Route::post('/detail/article', [artCtr::Class, 'detailArt']);


    
