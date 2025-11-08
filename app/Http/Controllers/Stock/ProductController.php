<?php

namespace App\Http\Controllers\Stock;

use App\Models\Product;
use App\Models\Category; // VSuccess/ Import du modèle Category
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Controller pour la gestion des produits par les vendeurs.
 * Les routes sont définies sous le préfixe 'stock/produits'.
 */
class ProductController extends Controller
{
    /**
     * Affiche une liste paginée des produits avec option de filtrage.
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $selectedCategoryId = $request->get('category_id');

        // Commence la requête de base pour les produits
        $products = Product::query();

        // Applique le filtre de catégorie si présent
        if ($selectedCategoryId) {
            $products->where('category_id', $selectedCategoryId);
        }

        // Récupère les produits avec pagination
        $products = $products->orderBy('name')->paginate(10)->withQueryString();

        // Passer la catégorie sélectionnée à la vue pour maintenir l'état du filtre
        return view('stock.produits.index', compact('products', 'categories', 'selectedCategoryId'));
    }

    /**
     * Affiche le formulaire de création de produit.
     */
    public function create()
    {
        // Charger toutes les catégories
        $categories = Category::orderBy('name')->get();

        // VSuccess/ CORRECTION VUE: Utilise 'stock.produits.form'
        return view('stock.produits.form', compact('categories'));
    }

    /**
     * Enregistre un nouveau produit.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string', // Description peut être ajoutée plus tard
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Product::create($request->all());

        return redirect()->route('stock.produits.index')->with('success', 'Produit créé avec succès !');
    }

    /**
     * Affiche le formulaire d'édition d'un produit.
     * VSuccess/ CORRIGÉ : Renommage de $product en $produit pour la liaison de modèle.
     */
    public function edit(Product $produit)
    {
        // Charger toutes les catégories
        $categories = Category::orderBy('name')->get();

        // La vue attend une variable $product, nous la créons à partir de $produit
        $product = $produit; 

        return view('stock.produits.form', compact('product', 'categories'));
    }

    /**
     * Met à jour le produit spécifié.
     * VSuccess/ CORRIGÉ : Renommage de $product en $produit pour la liaison de modèle.
     */
    public function update(Request $request, Product $produit)
    {
        $validator = Validator::make($request->all(), [
            // Utiliser $produit->id dans l'exception de la règle unique
            'name' => ['required', 'string', 'max:255', Rule::unique('products')->ignore($produit->id)], 
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $produit->update($request->all());

        return redirect()->route('stock.produits.index')->with('success', 'Produit mis à jour avec succès !');
    }

    /**
     * Supprime le produit spécifié.
     * VSuccess/ CORRIGÉ : Renommage de $product en $produit pour la liaison de modèle.
     */
    public function destroy(Product $produit)
    {
        $produit->delete();

        return redirect()->route('stock.produits.index')->with('success', 'Produit supprimé avec succès !');
    }
}