<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Enregistrer une Nouvelle Vente') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Sélectionner la Catégorie et Filtrer</h3>
                
                <form method="GET" action="{{ route('stock.ventes.create') }}" class="flex flex-col sm:flex-row gap-4 items-end">
                    <div class="flex-grow w-full sm:w-auto">
                        <label for="category_id" class="block text-sm font-medium text-gray-700">Filtrer par Catégorie</label>
                        <select name="category_id" id="category_id" onchange="this.form.submit()" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">-- Toutes les Catégories --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ $selectedCategoryId == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <a href="{{ route('stock.ventes.create') }}" class="w-full sm:w-auto inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition duration-150">
                        Réinitialiser
                    </a>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Produits Disponibles</h3>
                
                @if ($products->isEmpty())
                    <p class="text-gray-500">Aucun produit disponible en stock pour cette sélection.</p>
                @else
                    <div class="space-y-4 max-h-96 overflow-y-auto pr-2">
                        @foreach ($products as $product)
                            <div class="p-4 border border-gray-200 rounded-lg flex flex-col sm:flex-row justify-between items-center bg-gray-50" 
                                data-product-id="{{ $product->id }}" 
                                data-product-name="{{ $product->name }}"
                                data-product-price="{{ $product->price }}"
                                data-product-stock="{{ $product->stock }}">

                                <div class="w-full sm:w-1/3 mb-2 sm:mb-0">
                                    <p class="text-lg font-semibold text-gray-900">{{ $product->name }}</p>
                                    <p class="text-sm text-gray-600">
                                        Prix: <span class="font-bold text-indigo-600">{{ number_format($product->price, 2, ',', ' ') }} Ar</span> | 
                                        Stock: {{ $product->stock }}
                                    </p>
                                </div>
                                
                                <div class="flex items-center space-x-3 w-full sm:w-2/3 justify-end">
                                    <label for="qty_{{ $product->id }}" class="text-sm text-gray-700 hidden sm:block">Qté:</label>
                                    <input type="number" id="qty_{{ $product->id }}" min="1" max="{{ $product->stock }}" value="1" 
                                        class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm p-1 text-center"
                                        title="Stock maximum: {{ $product->stock }}"
                                        data-product-qty-input>
                                    
                                    <button type="button" 
                                        onclick="addToCart({{ $product->id }})"
                                        class="px-3 py-1 bg-green-600 text-white text-sm rounded-md hover:bg-green-700 transition duration-150">
                                        Ajouter
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Panier de Vente</h3>
                
                <table class="min-w-full divide-y divide-gray-200 mb-4">
                    <thead>
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                            <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Qté</th>
                            <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Prix Unitaire</th>
                            <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Sous-Total</th>
                            <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody id="cart-items-body" class="bg-white divide-y divide-gray-200">
                        <tr id="cart-empty-row">
                            <td colspan="5" class="px-3 py-4 text-center text-sm text-gray-500">Le panier est vide.</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="px-3 py-2 text-right font-bold text-gray-900">Total :</td>
                            <td id="cart-total" class="px-3 py-2 text-right font-bold text-lg text-indigo-600">0,00 Ar</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

                <form method="POST" action="{{ route('stock.ventes.store') }}" id="sale-form">
                    @csrf
                    <input type="hidden" name="products_to_sell" id="products-to-sell">

                    <button type="submit" id="submit-sale-btn" disabled
                        class="w-full inline-flex justify-center py-3 px-4 border border-transparent shadow-sm text-lg font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 disabled:opacity-50 disabled:cursor-not-allowed">
                        Finaliser la Vente
                    </button>
                </form>
            </div>
            
        </div>
    </div>
    
    
    <script>
        // Le panier stocké dans le navigateur. Clé = ID du Produit
        let cart = {}; 

        /**
         * Ajoute un produit au panier ou met à jour sa quantité.
         */
        function addToCart(productId) {
            const productElement = document.querySelector(`[data-product-id="${productId}"]`);
            const name = productElement.dataset.productName;
            const price = parseFloat(productElement.dataset.productPrice);
            const stock = parseInt(productElement.dataset.productStock);
            const qtyInput = document.getElementById(`qty_${productId}`);
            let quantity = parseInt(qtyInput.value);

            // Validation simple de la quantité
            if (quantity < 1 || quantity > stock) {
                alert(`Quantité invalide. Le stock maximum est ${stock}.`);
                qtyInput.value = 1; // Réinitialise à 1 ou la quantité maximale
                return;
            }

            // Si le produit est déjà dans le panier, ajouter la nouvelle quantité
            if (cart[productId]) {
                const newQuantity = cart[productId].quantity + quantity;
                if (newQuantity > stock) {
                    alert(`Attention : Vous ne pouvez pas ajouter cette quantité. Stock maximum atteint : ${stock}.`);
                    return;
                }
                cart[productId].quantity = newQuantity;
            } else {
                // Ajouter le nouveau produit au panier
                cart[productId] = { id: productId, name, price, stock, quantity };
            }

            // Réinitialiser l'input à 1 après l'ajout
            qtyInput.value = 1; 
            
            // Mettre à jour l'interface utilisateur
            renderCart();
        }

        /**
         * Met à jour la quantité d'un article dans le panier.
         */
        function updateCartQuantity(productId, newQuantity) {
            const item = cart[productId];
            if (!item) return;

            newQuantity = parseInt(newQuantity);

            if (newQuantity < 1) {
                delete cart[productId]; // Supprime si la quantité est 0 ou moins
            } else if (newQuantity > item.stock) {
                alert(`Quantité invalide. Stock maximum: ${item.stock}.`);
                document.getElementById(`cart-qty-${productId}`).value = item.quantity; // Conserve l'ancienne valeur
                return;
            } else {
                item.quantity = newQuantity;
            }

            renderCart();
        }

        /**
         * Supprime un article du panier.
         */
        function removeFromCart(productId) {
            delete cart[productId];
            renderCart();
        }

        /**
         * Met à jour l'affichage du panier (le tableau HTML) et le total.
         */
        function renderCart() {
            const body = document.getElementById('cart-items-body');
            const totalDisplay = document.getElementById('cart-total');
            const productsToSellInput = document.getElementById('products-to-sell');
            const submitButton = document.getElementById('submit-sale-btn');
            let total = 0;
            let html = '';

            // Parcourir les articles du panier
            for (const id in cart) {
                const item = cart[id];
                const subtotal = item.quantity * item.price;
                total += subtotal;

                html += `
                    <tr>
                        <td class="px-3 py-2 text-sm text-gray-900">${item.name}</td>
                        <td class="px-3 py-2 text-center">
                            <input type="number" 
                                id="cart-qty-${item.id}"
                                min="1" 
                                max="${item.stock}" 
                                value="${item.quantity}" 
                                onchange="updateCartQuantity(${item.id}, this.value)"
                                class="w-16 rounded-md border-gray-300 shadow-sm text-sm p-1 text-center" />
                        </td>
                        <td class="px-3 py-2 text-right text-sm text-gray-700">${item.price.toFixed(2).replace('.', ',')} Ar</td>
                        <td class="px-3 py-2 text-right font-medium text-gray-900">${subtotal.toFixed(2).replace('.', ',')} Ar</td>
                        <td class="px-3 py-2 text-right">
                            <button type="button" onclick="removeFromCart(${item.id})" class="text-red-600 hover:text-red-900 text-sm">
                                Retirer
                            </button>
                        </td>
                    </tr>
                `;
            }

            // Affichage du panier
            body.innerHTML = html || '<tr id="cart-empty-row"><td colspan="5" class="px-3 py-4 text-center text-sm text-gray-500">Le panier est vide.</td></tr>';
            
            // Affichage du total
            totalDisplay.textContent = total.toFixed(2).replace('.', ',') + ' Ar';

            // Mettre à jour le champ caché pour la soumission au serveur
            // Envoi uniquement des données nécessaires (ID et quantité)
            const productsArray = Object.values(cart).map(item => ({
                id: item.id,
                quantity: item.quantity,
                // On peut aussi envoyer le prix pour vérification côté serveur
                price: item.price
            }));

            productsToSellInput.value = JSON.stringify(productsArray);

            // Activer/Désactiver le bouton de soumission
            if (Object.keys(cart).length > 0) {
                submitButton.disabled = false;
            } else {
                submitButton.disabled = true;
            }
        }
    </script>
</x-app-layout>