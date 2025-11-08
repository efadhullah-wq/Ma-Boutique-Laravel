<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\User;

class RapportController extends Controller
{
    /**
     * Affiche les rapports de vente, avec statistiques et filtres de date.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        // Commencez la requête avec les relations nécessaires
        $query = Sale::with(['user', 'items.product']); 
        $pageTitle = 'Rapports de Vente Globaux';

        // 1. Filtrage par rôle (Vendeur ne voit que ses ventes)
        if ($user->role === 'vendeur') {
            $query->where('user_id', $user->id);
            $pageTitle = __('Mes Rapports de Vente');
        }

        // 2. Récupération des filtres de date
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        // Appliquer le filtre de date de début
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        // Appliquer le filtre de date de fin
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        // Cloner la requête pour calculer les statistiques sans la pagination
        $statsQuery = clone $query;

        // Récupérer les ventes paginées, en conservant les paramètres de filtre dans l'URL
        $sales = $query->latest()->paginate(15)->appends(request()->except('page'));

        // 3. Calcul des Statistiques
        $totalSalesCount = $statsQuery->count();
        $totalRevenue = $statsQuery->sum('total_amount');
        
        // Passer toutes les données à la vue
        return view('rapports.index', compact(
            'sales', 
            'pageTitle', 
            'totalSalesCount', 
            'totalRevenue', 
            'startDate', 
            'endDate'
        ));
    }
}