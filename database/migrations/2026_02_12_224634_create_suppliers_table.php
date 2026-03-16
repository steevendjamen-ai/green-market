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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom de l'entreprise ou du fournisseur (Obligatoire)
            $table->string('contact_name')->nullable(); // Nom de la personne à contacter
            $table->string('phone')->nullable(); // Téléphone
            $table->string('email')->nullable(); // Email
            $table->text('address')->nullable(); // Adresse physique
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};