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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Relation avec la table produits
            // constrained() crée la clé étrangère automatiquement
            // onDelete('cascade') supprime les avis si le produit est supprimé
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // Relation avec la table clients
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');

            // La note (souvent représentée par des étoiles)
            // On utilise tinyInteger car c'est un petit chiffre (1 à 5)
            $table->tinyInteger('rating')->default(5);

            // Le commentaire textuel du client
            $table->text('comment')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};