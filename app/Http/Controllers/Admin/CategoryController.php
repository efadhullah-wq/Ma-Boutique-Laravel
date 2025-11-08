<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    /**
     * Affiche la liste des catégories et le formulaire d'ajout.
     */
    public function index()
    {
        // Récupère toutes les catégories, triées par nom
        $categories = Category::orderBy('name')->get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Enregistre une nouvelle catégorie dans la base de données.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.categories.index')
                             ->withErrors($validator)
                             ->withInput();
        }

        // Création de la catégorie
        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée avec succès!');
    }

    /**
     * Supprime la catégorie spécifiée.
     */
    public function destroy(Category $category)
    {
        // Empêcher la suppression de la catégorie "Sans Catégorie"
        if ($category->name === 'Sans Catégorie') {
            return redirect()->route('admin.categories.index')->with('error', 'La catégorie par défaut "Sans Catégorie" ne peut pas être supprimée.');
        }

        // Réaffecter tous les produits de cette catégorie à "Sans Catégorie"
        $defaultCategory = Category::where('name', 'Sans Catégorie')->first();

        // Si la catégorie par défaut existe, réaffecter les produits
        if ($defaultCategory) {
            $category->products()->update(['category_id' => $defaultCategory->id]);
        }
        
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée avec succès et produits réaffectés!');
    }
    
    // Les méthodes show, edit, update sont omises pour garder le CRUD simple (gestion dans index)
}