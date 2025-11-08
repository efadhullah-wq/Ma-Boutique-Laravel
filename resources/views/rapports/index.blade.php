<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $pageTitle }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl p-6">
                
                <h3 class="text-xl font-bold text-gray-900 mb-6">Aperçu et Filtrage</h3>

                <!-- BLOC DE STATISTIQUES RÉSUMÉ -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-indigo-50 p-6 rounded-lg shadow-inner border border-indigo-200">
                        <p class="text-sm font-medium text-indigo-700">Revenu Total (Filtre Appliqué)</p>
                        <p class="text-4xl font-extrabold text-indigo-900 mt-1">
                            {{ format_ariary($totalRevenue) }} {{-- UTILISATION DU HELPER --}}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-lg shadow-inner border border-gray-200">
                        <p class="text-sm font-medium text-gray-700">Nombre Total de Ventes</p>
                        <p class="text-4xl font-extrabold text-gray-900 mt-1">
                            {{ $totalSalesCount }}
                        </p>
                    </div>
                </div>

                <!-- FORMULAIRE DE FILTRAGE PAR DATE -->
                <form method="GET" action="{{ route('admin.rapports.index') }}" class="mb-8 p-4 border border-gray-200 rounded-lg bg-gray-50 flex flex-col md:flex-row gap-4 items-end">
                    
                    <div class="flex-grow w-full md:w-auto">
                        <label for="start_date" class="block text-sm font-medium text-gray-700">Date de Début</label>
                        <input type="date" name="start_date" id="start_date" 
                            value="{{ $startDate }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>

                    <div class="flex-grow w-full md:w-auto">
                        <label for="end_date" class="block text-sm font-medium text-gray-700">Date de Fin</label>
                        <input type="date" name="end_date" id="end_date" 
                            value="{{ $endDate }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>

                    <div class="flex space-x-2 w-full md:w-auto">
                        <button type="submit" 
                            class="flex-1 px-4 py-2 bg-indigo-600 text-white font-medium rounded-md hover:bg-indigo-700 transition duration-150">
                            Filtrer
                        </button>
                        <a href="{{ route('admin.rapports.index') }}"
                           class="flex-1 text-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition duration-150">
                            Réinitialiser
                        </a>
                    </div>
                </form>

                <h3 class="text-xl font-bold text-gray-900 mb-6">Détail des Ventes</h3>

                @forelse ($sales as $sale)
                    <div class="border border-gray-100 rounded-lg p-4 mb-4 shadow-sm hover:shadow-md transition duration-200">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-3">
                            <div>
                                <p class="text-sm font-semibold text-indigo-700">
                                    Vente #{{ $sale->id }}
                                </p>
                                @if (isset($sale->user->name))
                                    <p class="text-xs text-gray-500">
                                        Vendu par: {{ $sale->user->name }}
                                    </p>
                                @endif
                                <p class="text-xs text-gray-400">
                                    Date: {{ $sale->created_at->format('d/m/Y H:i:s') }}
                                </p>
                            </div>
                            <p class="text-2xl font-extrabold text-indigo-600 mt-2 sm:mt-0">
                                {{ format_ariary($sale->total_amount) }} {{-- UTILISATION DU HELPER --}}
                            </p>
                        </div>

                        <!-- Détails des articles (Affichage plus propre) -->
                        <div class="mt-2 pt-2 border-t border-gray-100">
                            <ul class="space-y-1">
                                @foreach ($sale->items as $item)
                                    <li class="text-sm text-gray-700 flex justify-between">
                                        <span class="font-medium">{{ $item->product->name ?? 'Produit Supprimé' }}</span>
                                        <span class="text-gray-500">{{ $item->quantity }} x {{ format_ariary($item->price_at_sale) }}</span> {{-- UTILISATION DU HELPER --}}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-6 border border-dashed border-gray-300 rounded-lg">
                        Aucune vente trouvée pour les filtres appliqués.
                    </p>
                @endforelse

                <div class="mt-6">
                    {{ $sales->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>