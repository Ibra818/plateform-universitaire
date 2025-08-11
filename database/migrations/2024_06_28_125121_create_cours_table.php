<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Module;
use App\Models\Eleve;
use App\Models\Professeur;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cours', function( Blueprint $table){
            $table -> id();
            $table -> string('Nom');
            $table -> string('Type');
            $table -> string('Path');
            $table -> string('Chapitre');
            $table -> string('Niveau_d_etude');
            $table -> string('Prof_Nom') -> nullable();
            $table -> timestamps();
        });


        Schema::table('cours', function(Blueprint $table){
            $table -> foreignIdFor(Module::class) -> nullable() -> constrained() -> cascadeOnDelete();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cours_eleves');
        Schema::dropIfExists('cours');
        Schema::table('Notes', function(Blueprint $table){
            $table -> dropForeignIdFor('cours');
        });

    }
};
