<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Cette méthode ajoute la colonne supplier_id et crée la relation.
     */
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            // 1. On ajoute la colonne supplier_id (clé étrangère)
            // after('product_id') permet de bien placer la colonne visuellement dans la table
            $table->foreignId('supplier_id')
                  ->nullable() // Permet de ne pas bloquer les anciens achats sans fournisseur
                  ->after('product_id') 
                  ->constrained('suppliers') // Relie à la table fournisseurs
                  ->onDelete('cascade'); // Si on supprime un fournisseur, ses achats liés disparaissent
        });
    }

    /**
     * Reverse the migrations.
     * Cette méthode permet d'annuler les changements en cas de besoin.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            // On supprime d'abord la contrainte de clé étrangère, puis la colonne
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');
        });
    }
};