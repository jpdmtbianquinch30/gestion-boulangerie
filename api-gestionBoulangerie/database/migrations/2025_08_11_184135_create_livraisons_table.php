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
        Schema::create('livraisons', function (Blueprint $table) {
            $table->id();
            $table->string('statut')->default('en_cours'); // ex: en_cours, livree, annulee
            $table->string('adresse_livraison'); // adresse complète
            $table->dateTime('date_livraison_prevue')->nullable(); // date et heure estimée
            $table->dateTime('date_livraison_effective')->nullable(); // date et heure réelle

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livraisons');
    }
};
