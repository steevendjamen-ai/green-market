<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Ex: SOLDES2026
            $table->enum('type', ['fixed', 'percent']); // Réduction fixe (CFA) ou pourcentage (%)
            $table->decimal('reward', 10, 2); // Le montant ou le pourcentage
            $table->integer('usage_limit')->default(100); // Nombre max d'utilisations
            $table->integer('used_count')->default(0); // Nombre de fois utilisé
            $table->date('expires_at'); // Date de fin de l'offre
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};