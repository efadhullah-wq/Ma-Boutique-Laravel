<?php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    /**
     * Affiche la liste des produits avec possibilité de filtrer par catégorie.
     */
    public function index(Request $request)
    {
        // 1. Charger toutes les catégories pour le filtre
        $categories = Category::orderBy('name')->get();
        
        // 2. Début de la requête pour les produits
        $products = Product::query()
            ->with('category');
        
        // 3. Application du filtre si category_id est présent
        $selectedCategoryId = $request->input('category_id');
        if ($selectedCategoryId) {
            $products->where('category_id', $selectedCategoryId);
        }

        // Exécuter la requête et paginer
        $products = $products->orderBy('name')->paginate(10)->withQueryString();
        
        // VSuccess/ CHEMIN DE VUE CORRIGÉ
        return view('stock.produits.index', compact('products', 'categories', 'selectedCategoryId'));
    }

    /**
     * Affiche le formulaire de création de produit.
     */
    public function create()
    {
        // VSuccess/ Charger toutes les catégories
        $categories = Category::orderBy('name')->get(); 
        
        // VSuccess/ CHEMIN DE VUE CORRIGÉ
        return view('stock.produits.create-edit', compact('categories'));
    }

    /**
     * Enregistre un nouveau produit.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        Product::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        // VSuccess/ CHEMIN DE ROUTE CORRIGÉ si besoin (maintenu à admin.products.index par convention)
        return redirect()->route('admin.products.index')->with('success', 'Produit créé avec succès!');
    }

    /**
     * Affiche le formulaire d'édition d'un produit.
     */
    public function edit(Product $product)
    {
        // VSuccess/ Charger toutes les catégories pour l'édition
        $categories = Category::orderBy('name')->get(); 

        // VSuccess/ CHEMIN DE VUE CORRIGÉ
        return view('stock.produits.create-edit', compact('product', 'categories'));
    }

    /**
     * Met à jour le produit spécifié.
     */
    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $product->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produit mis à jour avec succès!');
    }

    /**
     * Supprime le produit spécifié.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produit supprimé avec succès!');
    }
}