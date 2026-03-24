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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            
            // L'identifiant unique de la transaction (donné par Campay ou Monetbil)
            $table->string('transaction_id')->unique()->nullable();
            
            // Référence interne pour retrouver la commande
            $table->string('order_reference')->unique();
            
            // Détails financiers (Le montant en FCFA)
            $table->decimal('amount', 12, 2);
            $table->string('currency')->default('XAF');
            
            // Infos client
            $table->string('phone_number'); // Le numéro 6xxxxxxxx qui a payé
            $table->string('payment_method')->default('mobile_money'); // OM ou MOMO
            
            // Statut de la transaction
            // 'PENDING' (en attente), 'SUCCESSFUL' (réussi), 'FAILED' (échoué)
            $table->enum('status', ['PENDING', 'SUCCESSFUL', 'FAILED', 'CANCELLED'])->default('PENDING');
            
            // Pour stocker la réponse complète de l'API en cas de besoin (log)
            $table->text('api_response')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};