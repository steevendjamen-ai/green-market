<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            // Lien avec le bastion
            $table->foreignId('store_id')->constrained()->onDelete('cascade');
            
            $table->string('first_name');
            $table->string('last_name');
            $table->string('role');
            $table->string('phone')->nullable();
            $table->string('email')->nullable(); // Corrigé ici pour éviter l'erreur 1364
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('employees');
    }
};