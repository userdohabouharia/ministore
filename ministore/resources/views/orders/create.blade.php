@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Nouvelle Commande
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('orders.store') }}">
                        @csrf
                        
                        <div class="mb-6">
                            <label for="customer_id" class="block text-gray-700 text-sm font-bold mb-2">Client *</label>
                            <select name="customer_id" id="customer_id" 
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    required>
                                <option value="">Sélectionnez un client</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->email }})</option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-4">Produits de la commande</h3>
                            
                            <div id="products-container">
                                <div class="product-row mb-4 p-4 border rounded">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Produit *</label>
                                            <select name="products[0][id]" 
                                                    class="product-select shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                                    required>
                                                <option value="">Sélectionnez un produit</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->id }}" 
                                                            data-price="{{ $product->price }}"
                                                            data-stock="{{ $product->quantity }}">
                                                        {{ $product->name }} - {{ number_format($product->price, 2) }} MAD (Stock: {{ $product->quantity }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Quantité *</label>
                                            <input type="number" name="products[0][quantity]" min="1" value="1" 
                                                   class="quantity shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                                   required>
                                        </div>
                                        <div class="flex items-end">
                                            <button type="button" class="remove-product bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                                Supprimer
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="add-product" class="mt-2 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Ajouter un produit
                            </button>
                            </div>
                            
                            <p class="text-sm text-gray-500 mt-2">
                                <strong>Note :</strong> Laissez les champs produits vides pour les lignes non utilisées.
                            </p>
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Créer la commande
                            </button>
                            <a href="{{ route('orders.index') }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let productCounter = 1;
            const container = document.getElementById('products-container');
            
            // Ajouter un produit
            document.getElementById('add-product').addEventListener('click', function() {
                const newRow = document.querySelector('.product-row').cloneNode(true);
                const newIndex = productCounter++;
                
                // Mettre à jour les noms des champs
                newRow.innerHTML = newRow.innerHTML
                    .replace(/products\[\d+\]/g, `products[${newIndex}]`);
                
                // Réinitialiser les valeurs
                const select = newRow.querySelector('select');
                const input = newRow.querySelector('input');
                select.selectedIndex = 0;
                input.value = 1;
                
                // Ajouter l'événement de suppression
                newRow.querySelector('.remove-product').addEventListener('click', function() {
                    newRow.remove();
                });
                
                container.appendChild(newRow);
            });
            
            // Supprimer un produit
            document.addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('remove-product')) {
                    if (document.querySelectorAll('.product-row').length > 1) {
                        e.target.closest('.product-row').remove();
                    } else {
                        alert('Vous devez avoir au moins un produit dans la commande.');
                    }
                }
            });
            
            // Validation du formulaire
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const customerId = document.getElementById('customer_id').value;
                let hasProducts = false;
                
                // Vérifier si au moins un produit est sélectionné
                document.querySelectorAll('.product-select').forEach(select => {
                    if (select.value) {
                        hasProducts = true;
                        
                        // Vérifier la quantité par rapport au stock
                        const quantity = parseInt(select.closest('.product-row').querySelector('.quantity').value) || 0;
                        const stock = parseInt(select.options[select.selectedIndex].dataset.stock) || 0;
                        
                        if (quantity > stock) {
                            e.preventDefault();
                            alert(`La quantité demandée pour ${select.options[select.selectedIndex].text.split(' - ')[0]} dépède le stock disponible (${stock})`);
                            return false;
                        }
                    }
                });
                
                if (!customerId) {
                    e.preventDefault();
                    alert('Veuillez sélectionner un client.');
                    return false;
                }
                
                if (!hasProducts) {
                    e.preventDefault();
                    alert('Veuillez sélectionner au moins un produit.');
                    return false;
                }
                
                return true;
            });
        });
    </script>
@endsection