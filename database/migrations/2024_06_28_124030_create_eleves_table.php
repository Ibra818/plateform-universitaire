<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Eleve;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('eleves', function (Blueprint $table) {
            $table -> id();
            $table -> string('Matricule', 6) -> unique();
            $table -> string('Nom_Prenom');
            $table -> integer('Age');
            $table -> string('Photo');
            $table -> string('Email');
            $table -> string('Password');
            $table -> string("Annee_d_etude");
            $table -> rememberToken();
            $table -> timestamps();

        });

           }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eleves');
        Schema::table('notes', function(Blueprint $table){
            $table -> dropForeignIdFor('eleves');
        });
    }
};
