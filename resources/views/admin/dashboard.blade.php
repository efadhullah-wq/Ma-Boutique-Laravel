<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de Bord Administratif') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- 1. CARTES DE STATISTIQUES CLÉS -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

                <!-- Carte 1: Revenu Total -->
                <div class="bg-white overflow-hidden shadow-xl rounded-xl p-5 border-l-4 border-indigo-600 hover:shadow-2xl transition duration-300">
                    <p class="text-sm font-medium text-gray-500">Revenu Global Total</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">
                        {{ format_ariary($totalRevenue) }} {{-- UTILISATION DU HELPER --}}
                    </p>
                    <p class="text-xs text-gray-400 mt-2">Depuis le début des opérations.</p>
                </div>

                <!-- Carte 2: Ventes de la Semaine -->
                <div class="bg-white overflow-hidden shadow-xl rounded-xl p-5 border-l-4 border-green-600 hover:shadow-2xl transition duration-300">
                    <p class="text-sm font-medium text-gray-500">Revenu Hebdomadaire</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">
                        {{ format_ariary($weeklyRevenue) }} {{-- UTILISATION DU HELPER --}}
                    </p>
                    <p class="text-xs text-gray-400 mt-2">Du total de {{ $weeklyTransactions }} transactions.</p>
                </div>

                <!-- Carte 3: Transactions Totales -->
                <div class="bg-white overflow-hidden shadow-xl rounded-xl p-5 border-l-4 border-yellow-600 hover:shadow-2xl transition duration-300">
                    <p class="text-sm font-medium text-gray-500">Total Transactions</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">
                        {{ $totalTransactions }}
                    </p>
                    <p class="text-xs text-gray-400 mt-2">Nombre total de ventes enregistrées.</p>
                </div>

                <!-- Carte 4: Utilisateurs (Vendeurs/Admin) -->
                <div class="bg-white overflow-hidden shadow-xl rounded-xl p-5 border-l-4 border-red-600 hover:shadow-2xl transition duration-300">
                    <p class="text-sm font-medium text-gray-500">Total Utilisateurs</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">
                        {{ $totalUsers }}
                    </p>
                    <p class="text-xs text-gray-400 mt-2">Administrateurs et Vendeurs actifs.</p>
                </div>
            </div>

            <!-- 2. CLASSEMENT DES MEILLEURES VENTES ET ACTIONS RAPIDES -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Colonne Gauche: Top 5 des produits vendus -->
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-xl rounded-xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        Top 5 des Produits (par Quantité Vendue)
                    </h3>
                    
                    @if ($topSellingProducts->isEmpty())
                        <p class="text-gray-500 py-4">Aucune donnée de vente pour le classement.</p>
                    @else
                        <ul class="divide-y divide-gray-200">
                            @foreach ($topSellingProducts as $index => $item)
                                @php
                                    $rank = $index + 1;
                                    $bgColor = $rank == 1 ? 'bg-yellow-50' : ($rank == 2 ? 'bg-gray-50' : ($rank == 3 ? 'bg-yellow-50' : ''));
                                    $rankColor = $rank <= 3 ? 'text-yellow-600' : 'text-gray-500';
                                @endphp
                                <li class="flex justify-between items-center py-3 {{ $bgColor }} rounded-md px-2 hover:bg-opacity-75 transition duration-150">
                                    <div class="flex items-center space-x-4">
                                        <!-- Affichage du Rang -->
                                        <span class="text-lg font-bold w-6 text-center {{ $rankColor }}">
                                            @if ($rank == 1) 🥇 @elseif ($rank == 2) 🥈 @elseif ($rank == 3) 🥉 @else #{{ $rank }} @endif
                                        </span>
                                        <div>
                                            <p class="text-lg font-semibold text-gray-900">{{ $item->product->name ?? 'Produit Supprimé' }}</p>
                                            <p class="text-sm text-gray-500">
                                                Catégorie: {{ $item->product->category->name ?? 'N/A' }} 
                                            </p>
                                        </div>
                                    </div>
                                    <!-- Affichage de la Quantité Vendue -->
                                    <p class="text-xl font-extrabold text-indigo-600">{{ $item->total_quantity_sold }} unités</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Colonne Droite: Actions Rapides -->
                <div class="lg:col-span-1 bg-white overflow-hidden shadow-xl rounded-xl p-6 h-full flex flex-col justify-start">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        Actions Rapides
                    </h3>
                    
                    <div class="space-y-3">
                        <a href="{{ route('admin.users.create') }}" 
                           class="w-full flex items-center justify-between p-3 bg-indigo-50 border border-indigo-200 text-indigo-700 font-semibold rounded-lg hover:bg-indigo-100 transition duration-150 shadow-sm">
                            <span>Créer un Nouvel Utilisateur</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        
                        <a href="{{ route('stock.produits.index') }}" 
                           class="w-full flex items-center justify-between p-3 bg-gray-50 border border-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-100 transition duration-150 shadow-sm">
                            <span>Gérer le Stock / Produits</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 2a5 5 0 00-5 5v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2H7V7a3 3 0 013-3h.001z" />
                            </svg>
                        </a>

                        <a href="{{ route('admin.rapports.index') }}" 
                           class="w-full flex items-center justify-between p-3 bg-green-50 border border-green-200 text-green-700 font-semibold rounded-lg hover:bg-green-100 transition duration-150 shadow-sm">
                            <span>Consulter les Rapports de Vente</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 001.414 1.414l3.5-3.5a1 1 0 000-1.414l-3.5-3.5a1 1 0 10-1.414 1.414L7.586 13H5V5h12V3H3z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>