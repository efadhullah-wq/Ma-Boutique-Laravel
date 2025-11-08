<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            // Lien vers la vente
            $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade'); 
            // Lien vers le produit
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); 
            $table->integer('quantity');
            $table->decimal('price_at_sale', 8, 2); // Prix unitaire au moment de la vente
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};