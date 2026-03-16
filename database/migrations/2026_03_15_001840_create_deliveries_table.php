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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            
            // Relation avec la vente (Une livraison est liée à une transaction)
            $table->foreignId('sale_id')->constrained()->onDelete('cascade');
            
            // Informations sur le transport
            $table->string('tracking_number')->unique()->nullable(); // Ex: TRK-2026-XXXX
            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
            
            // Détails de la destination
            $table->string('delivery_address');
            $table->string('city')->default('Douala');
            $table->string('route_itinerary')->nullable(); // Ex: Akwa -> Bonanjo -> Deido
            
            // Aspects financiers et logistiques
            $table->decimal('delivery_cost', 10, 2)->default(0); // Frais de livraison
            $table->text('notes')->nullable(); // Instructions spéciales (ex: "Appeler à l'arrivée")
            
            // Statuts de la livraison
            // pending: en attente, shipped: en cours, delivered: livré, failed: échoué
            $table->enum('status', ['pending', 'shipped', 'delivered', 'failed', 'cancelled'])
                  ->default('pending');
            
            // Suivi temporel
            $table->timestamp('estimated_arrival')->nullable(); // Arrivée prévue
            $table->timestamp('delivered_at')->nullable(); // Heure réelle de livraison
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};