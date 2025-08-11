<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\MOdels\Cour;
use App\MOdels\Professeur;
use App\MOdels\Eleve;
use App\MOdels\Article;
use App\MOdels\Administrateur;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('commentaires', function (Blueprint $table) {
            $table -> id();
            $table -> longText('Commentaire');
            $table -> string('auteur');
            $table -> timestamps();
        });

        Schema::table('commentaires', function(Blueprint $table){
            $table -> foreignIdfor(Cour::class) -> nullable() -> constrained() -> cascadeonDelete();
            $table -> foreignIdfor(Article::class) -> nullable() -> constrained() -> cascadeonDelete();

        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commentaires');
    }
};
