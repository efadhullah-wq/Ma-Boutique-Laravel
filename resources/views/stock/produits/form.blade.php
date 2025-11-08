<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($product) ? __('Modifier le produit') . ': ' . $product->name : __('Ajouter un nouveau produit') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- VSuccess/ CORRECTION ROUTE: 'stock.produits.update' ou 'stock.produits.store' -->
                <form method="POST" action="{{ isset($product) ? route('stock.produits.update', $product) : route('stock.produits.store') }}">
                    @csrf
                    @if (isset($product))
                        @method('PUT')
                    @endif

                    <div>
                        <x-input-label for="name" :value="__('Nom du produit')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $product->name ?? '')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- CHAMP CATÉGORIE -->
                    <div class="mt-4">
                        <label for="category_id" class="block text-sm font-medium text-gray-700">Catégorie</label>
                        <select name="category_id" id="category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" 
                                    @if (isset($product) && $product->category_id == $category->id)
                                        selected
                                    @elseif (!isset($product) && old('category_id') == $category->id)
                                        selected
                                    @endif
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="flex items-center space-x-4 mt-4">
                        <div class="flex-1">
                            <x-input-label for="price" :value="__('Prix')" />
                            <x-text-input id="price" class="block mt-1 w-full" type="number" name="price" :value="old('price', $product->price ?? '')" required step="0.01" min="0" />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <div class="flex-1">
                            <x-input-label for="stock" :value="__('Quantité en stock')" />
                            <!-- Nom de l'input stock corrigé dans la version précédente -->
                            <x-text-input id="stock" class="block mt-1 w-full" type="number" name="stock" :value="old('stock', $product->stock ?? '')" required min="0" />
                            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <x-primary-button>
                            {{ isset($product) ? __('Mettre à jour le produit') : __('Enregistrer le produit') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>