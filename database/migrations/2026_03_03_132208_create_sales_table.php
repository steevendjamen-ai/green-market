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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            // LIEN AVEC LE PRODUIT (Indispensable)
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // LIEN AVEC LE CLIENT (La nouveauté pour ta gestion client)
            // On utilise nullable() car une vente peut être faite à un client "Anonyme"
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('set null');

            // DÉTAILS DE LA TRANSACTION
            $table->integer('quantity'); // Nombre d'articles vendus
            $table->decimal('total_price', 12, 2); // Prix total (ex: 5000.00)
            $table->date('sale_date'); // Date de la vente
            
            $table->timestamps(); // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};