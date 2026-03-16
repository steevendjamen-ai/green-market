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
        Schema::create('sale_details', function (Blueprint $table) {
            $table->id();

            // Relation avec la vente parente
            // Si on supprime une vente, les détails sont supprimés automatiquement (cascade)
            $table->foreignId('sale_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Relation avec le produit
            $table->foreignId('product_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Informations sur la transaction
            $table->integer('quantity'); // Nombre d'unités vendues
            
            // On stocke le prix au moment de la vente (car le prix du produit peut changer plus tard)
            $table->decimal('price', 10, 2); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_details');
    }
};