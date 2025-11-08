<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventes', function (Blueprint $table) {
            $table->id();

            // Clé étrangère vers la table 'products'
            // onDelete('cascade') signifie que si un produit est supprimé, ses ventes aussi.
            // (On peut le changer pour 'set null' si on veut garder l'historique)
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');

            // Clé étrangère vers la table 'users' (pour savoir quel vendeur a fait la vente)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->integer('quantity_sold'); // Quantité vendue lors de cette transaction

            // On stocke le prix unitaire au moment de la vente (important si les prix changent)
            $table->decimal('unit_price', 10, 2); 

            // On stocke le total pour simplifier les rapports
            $table->decimal('total_price', 10, 2);

            $table->timestamps(); // 'created_at' servira de date de vente
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventes');
    }
};