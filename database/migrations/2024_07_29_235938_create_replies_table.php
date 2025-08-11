<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Commentaire;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('replies', function (Blueprint $table) {
            $table->id();
            $table -> longText('contenu');
            $table ->string('auteur');
            $table->timestamps();
        });

        Schema::table('replies', function(Blueprint $table){
            $table -> foreignIdFor(Commentaire::class) -> constrained() -> cascadeonDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('replies');
        Schema::table('replies', function(Blueprint $table){
            $table -> dropForeignIdFor('commentaires');
        });
    }
};
