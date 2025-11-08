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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name')->unique();
            
            // VSuccess/ NOUVELLES COLONNES AJOUTÉES
            $table->text('description')->nullable(); // Optionnel mais bonne pratique
            $table->decimal('price', 8, 2);
            $table->integer('stock'); // Colonne 'stock' manquante
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};