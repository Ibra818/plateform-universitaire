<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Administrateur;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table -> id();
            $table -> string('titre');
            $table -> string('photo') -> nullable();
            $table -> longText('contenu');
            $table -> integer('Lu') -> nullable();
            $table -> integer('document') -> nullable();
            $table -> timestamps();
        });

        Schema::table('articles', function(Blueprint $table){
            $table -> foreignIdFor(Administrateur::class) -> constrained() -> cascadeonDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
        
        Schema::table('articles', function(Blueprint $table){

            $table -> dropForeignIdFor(Administrateur::class);
        });
    }
};
