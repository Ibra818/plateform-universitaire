<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\emploi_du_temps;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('matieres', function (Blueprint $table) {
            $table -> id();
            $table -> string('module');
            $table -> integer('heure_debut');
            $table -> integer('heure_fin');
            $table -> string('professeur_en_charge');
            $table -> timestamps();
        });

        Schema::table('matieres', function(Blueprint $table){
            $table -> foreignIdFor(emploi_du_temps::class) -> constrained() -> cascadeonDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matieres');
        Schema::table('matieres', function(Blueprint $table){
            $table -> dropForeignIdFor(emploi_du_temps::class);
        });

    }
};
