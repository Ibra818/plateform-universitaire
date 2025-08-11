<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Module;
use App\Models\Eleve;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table -> id();
            $table -> integer('Note');
            $table -> string('Type');
            $talbe -> string('module_nom');
            $table -> timestamps();
        });

        //Ajout de la clé etrangère de la table cours.
        Schema::table('notes', function(Blueprint $table){
            $table -> foreignIdFor(Module::class) -> nullable() -> constrained() -> cascadeOnDelete();
            $table -> foreignIdFor(Eleve::class) -> nullable() -> constrained() -> cascadeOnDelete();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
