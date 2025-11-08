<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute les migrations (ajoute les colonnes).
     */
    public function up(): void
    {
        // On modifie la table existante 'products'
        Schema::table('products', function (Blueprint $table) {
            // Ajout de la colonne description (texte, peut être nulle)
            $table->text('description')->nullable()->after('name'); 
            
            // Ajout de la colonne stock (nombre entier)
            $table->integer('stock')->after('price'); 
        });
    }

    /**
     * Annule les migrations (supprime les colonnes).
     */
    public function down(): void
    {
        // Instructions pour supprimer les colonnes si la migration est annulée
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('description');
            $table->dropColumn('stock');
        });
    }
};