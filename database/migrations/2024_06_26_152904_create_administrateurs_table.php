<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('administrateurs', function (Blueprint $table) {
            $table -> id();
            $table -> string('matricule', 6) -> unique();
            $table -> string('Nom_Prenom');
            $table -> string('Photo') -> nullable();
            $table -> integer('Age');
            $table -> string('Email') -> unique();
            $table -> string("Password");
            $table -> string('Role') -> nullable();
            $table -> rememberToken();
            $table -> timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('administrateurs');
    }
};
