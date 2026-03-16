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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            
            // Le titre ou l'objet de la campagne (ex: "Promo de Noël")
            $table->string('title');
            
            // Le contenu complet du message envoyé
            $table->text('message');
            
            // Le canal utilisé (SMS, Email, WhatsApp, etc.)
            $table->string('type'); 
            
            // Nombre de clients ayant reçu ce message au moment de l'envoi
            $table->integer('recipients_count')->default(0);
            
            // Statut pour savoir si l'envoi a réussi (optionnel, pour ton rapport)
            $table->string('status')->default('sent'); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};