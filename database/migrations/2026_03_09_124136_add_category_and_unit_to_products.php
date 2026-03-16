<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Cette fonction crée les colonnes dans la base de données.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Ajout de la catégorie après le prix
            if (!Schema::hasColumn('products', 'category')) {
                $table->string('category')->nullable()->after('price');
            }

            // Ajout de l'unité (Régime, Sac, etc.) après le stock
            if (!Schema::hasColumn('products', 'unit')) {
                $table->string('unit')->default('Unité')->after('stock');
            }
        });
    }

    /**
     * Reverse the migrations.
     * Cette fonction permet de revenir en arrière si besoin.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['category', 'unit']);
        });
    }
};