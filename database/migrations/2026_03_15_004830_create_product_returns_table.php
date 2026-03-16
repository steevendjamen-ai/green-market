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
        Schema::create('product_returns', function (Blueprint $table) {
            $table->id();

            // Relation avec la vente d'origine
            $table->foreignId('sale_id')->constrained()->onDelete('cascade');

            // Relation avec le produit retourné
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // Détails du retour
            $table->integer('quantity')->default(1);
            $table->string('reason'); // Ex: "Produit périmé", "Erreur client", "Défectueux"
            
            // Type de traitement
            // refund: Remboursement cash, exchange: Échange contre un autre produit
            $table->enum('return_type', ['refund', 'exchange'])->default('refund');

            // Aspect financier
            $table->decimal('refund_amount', 10, 2)->default(0);

            // État du processus
            // pending: En attente de vérification
            // approved: Retour validé et stock réintégré
            // rejected: Retour refusé (ex: produit déjà utilisé)
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            // Audit
            $table->text('admin_notes')->nullable(); // Pour expliquer pourquoi un retour est rejeté
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_returns');
    }
};