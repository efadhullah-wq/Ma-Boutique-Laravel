<?php

namespace App\Http\Controllers\Stock;

use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class VenteController extends Controller
{
    /**
     * Affiche le formulaire d'enregistrement de vente avec filtrage des produits.
     */
    public function create(Request $request)
    {
        // 1. Charger toutes les catégories pour le sélecteur
        $categories = Category::orderBy('name')->get();
        
        // 2. Récupérer l'ID de catégorie sélectionné depuis la requête GET
        $selectedCategoryId = $request->get('category_id');
        
        // 3. Initialiser la requête des produits
        $productsQuery = Product::query()
                            // Ne sélectionner que les produits en stock
                            ->where('stock', '>', 0) 
                            ->orderBy('name');
        
        // 4. Appliquer le filtre si une catégorie est sélectionnée
        if ($selectedCategoryId) {
            // VSuccess/ Filtre actif
            $productsQuery->where('category_id', $selectedCategoryId);
        }
        
        // 5. Récupérer les produits (sans pagination pour une sélection facile)
        $products = $productsQuery->get();

        // VSuccess/ Nous aurons besoin d'une vue nommée 'stock.ventes.create'
        return view('stock.ventes.create', compact('categories', 'products', 'selectedCategoryId'));
    }

    /**
     * Enregistre la nouvelle vente.
     */
    public function store(Request $request)
    {
        // ... (Validation de base) ...
        
        $items = json_decode($request->input('products_to_sell'), true);
        if (empty($items)) {
            return redirect()->back()->with('error', 'Le panier de vente est vide.');
        }

        DB::beginTransaction();
        try {
            $totalSaleAmount = 0;
            $itemsToProcess = [];

            // Pré-validation des stocks et calcul du total
            foreach ($items as $item) {
                $product = Product::lockForUpdate()->find($item['id']);
                $quantity = (int) $item['quantity'];
                
                if (!$product || $product->stock < $quantity) {
                    DB::rollBack();
                    return redirect()->back()->with('error', 'Échec de la vente : Stock insuffisant pour le produit ' . ($product ? $product->name : 'inconnu') . '.')->withInput();
                }

                $itemsToProcess[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => (float) $item['price'] // Prix du moment de l'ajout
                ];
                $totalSaleAmount += $quantity * (float) $item['price'];
            }

            // 1. Créer l'enregistrement de la Vente
            $sale = Sale::create([
                'user_id' => auth()->id(), 
                'total_amount' => $totalSaleAmount,
            ]);

            // 2. Traiter les articles
            foreach ($itemsToProcess as $itemData) {
                $product = $itemData['product'];

                // 2.a. Enregistrer l'article de la vente
                SaleItem::create([
                    'sale_id' => $sale->id, 
                    'product_id' => $product->id, 
                    'quantity' => $itemData['quantity'], 
                    'price_at_sale' => $itemData['price']
                ]);
                
                // 2.b. Mettre à jour le stock
                $product->stock -= $itemData['quantity'];
                $product->save();
            }

            DB::commit();

            return redirect()->route('stock.ventes.create')->with('success', 'Vente de ' . number_format($totalSaleAmount, 2, ',', ' ') . ' € enregistrée avec succès ! (ID Vente: ' . $sale->id . ')');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Une erreur inattendue est survenue lors de l\'enregistrement de la vente.')->withInput();
        }
    }
}