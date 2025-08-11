<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Professeur;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('professeurs', function (Blueprint $table) {
            $table -> id();
            $table -> string('matricule', 6) -> unique();
            $table -> string('Nom_Prenom');
            $table -> string('Photo');
            $table -> integer('Age');
            $table -> string('Email');
            $table -> string('Password');
            $table -> rememberToken();
            $table -> timestamps();
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professeurs');
        Schema::table('cours', function(Blueprint $table){
            $table -> dropForeignIdFor(Professeur::class);
        });
    }
};
