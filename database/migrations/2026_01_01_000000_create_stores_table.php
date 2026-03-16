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
        Schema::create('stores', function (Blueprint $table) {
            $table->id(); // ID unique (utilisé comme clé étrangère par employees et products)
            
            $table->string('name'); // Nom du bastion / boutique
            
            // On ajoute le téléphone directement ici pour éviter l'erreur de tes photos
            $table->string('phone')->nullable(); 
            
            $table->string('address')->nullable(); // Localisation
            $table->string('manager_name')->nullable(); // Nom du gérant
            
            $table->timestamps(); // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};