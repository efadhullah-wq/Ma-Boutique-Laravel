<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestion du Stock (Produits)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Messages de succès/erreur -->
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- Bouton d'ajout de produit -->
            <div class="flex justify-between items-center">
                <!-- VSuccess/ CORRECTION ROUTE: 'stock.produits.create' -->
                <a href="{{ route('stock.produits.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                    + Ajouter un nouveau produit
                </a>
            </div>

            <!-- FORMULAIRE DE FILTRAGE PAR CATÉGORIE -->
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Filtrer les Produits</h3>
                
                <!-- VSuccess/ CORRECTION ROUTE: 'stock.produits.index' -->
                <form method="GET" action="{{ route('stock.produits.index') }}" class="flex flex-col sm:flex-row gap-4 items-end">
                    
                    <div class="flex-grow w-full sm:w-auto">
                        <label for="category_id" class="block text-sm font-medium text-gray-700">Sélectionner une Catégorie</label>
                        <select name="category_id" id="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">-- Toutes les Catégories --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ $selectedCategoryId == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full sm:w-auto inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150">
                        Filtrer
                    </button>

                    <!-- VSuccess/ CORRECTION ROUTE: 'stock.produits.index' pour réinitialiser -->
                    <a href="{{ route('stock.produits.index') }}" class="w-full sm:w-auto inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                        Réinitialiser
                    </a>
                </form>
            </div>


            <!-- Tableau des produits -->
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Liste des Produits</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nom
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Catégorie
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Prix
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Stock
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($products as $product)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $product->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                {{ $product->category->name ?? 'Non classé' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            {{ number_format($product->price, 2, ',', ' ') }} Ar
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm @if ($product->stock < 5) text-red-500 font-bold @else text-green-600 @endif">
                                            {{ $product->stock }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <!-- VSuccess/ CORRECTION ROUTE: 'stock.produits.edit' -->
                                            <a href="{{ route('stock.produits.edit', $product) }}" class="text-indigo-600 hover:text-indigo-900 transition duration-150">
                                                Modifier
                                            </a>
                                            <!-- VSuccess/ CORRECTION ROUTE: 'stock.produits.destroy' -->
                                            <form action="{{ route('stock.produits.destroy', $product) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 transition duration-150">
                                                    Supprimer
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                            Aucun produit trouvé.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Liens de pagination -->
                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>