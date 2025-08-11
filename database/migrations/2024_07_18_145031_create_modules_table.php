<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Professeur;
use App\Models\Eleve;
use App\Models\Module;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table-> id();
            $table-> string('nom') -> unique();
            $table-> string('Annee_d_etude');
            $prof -> string('prof_nom') -> nullable();
            $table->timestamps();
        });

        Schema::table('modules', function(Blueprint $table){
            $table -> foreignIdFor(Professeur::class) -> constrained() -> cascadeonDelete();
        });

        Schema::create('Module_Eleve', function(Blueprint $table){
            $table -> foreignIdFor(Module::class) -> constrained() -> cascadeOnDelete();
            $table -> foreignIdFor(Eleve::class) -> contrained() -> cascadeOnDelete();
            $table -> primary('Module_id', 'eleve_id');
   
           });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
        Schema::table('modules', function(Blueprint $table){
            $table -> dropForeignIdFor('professeurs');
        });
    }
};
