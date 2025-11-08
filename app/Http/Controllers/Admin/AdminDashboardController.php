<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SaleItem;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Affiche le tableau de bord principal avec les statistiques.
     */
    public function index()
    {
        // 1. STATISTIQUES GLOBALES (TOUTES PÉRIODES)
        // Note: Assurez-vous que les modèles Sale, SaleItem et User sont correctement importés
        
        $totalRevenue = Sale::sum('total_amount');
        $totalTransactions = Sale::count();
        $totalUsers = User::count();
        
        // 2. TOP 5 DES PRODUITS VENDUS (par quantité)
        // Cette requête utilise l'agrégation de base de données pour obtenir le classement
        $topSellingProducts = SaleItem::select('product_id', DB::raw('SUM(quantity) as total_quantity_sold'))
            ->groupBy('product_id')
            ->orderByDesc('total_quantity_sold')
            ->limit(5)
            // Assurez-vous que la relation 'product' existe et est bien définie dans le modèle SaleItem
            ->with('product') 
            ->get();

        // 3. STATISTIQUES DE LA SEMAINE EN COURS
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        $weeklyRevenue = Sale::whereBetween('created_at', [$startOfWeek, $endOfWeek])->sum('total_amount');
        $weeklyTransactions = Sale::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();


        // Retourne la vue avec toutes les données pour l'affichage
        return view('admin.dashboard', [
            'totalRevenue' => $totalRevenue,
            'totalTransactions' => $totalTransactions,
            'totalUsers' => $totalUsers,
            'weeklyRevenue' => $weeklyRevenue,
            'weeklyTransactions' => $weeklyTransactions,
            'topSellingProducts' => $topSellingProducts,
        ]);
    }
}