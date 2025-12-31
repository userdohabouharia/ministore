@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Détails du Produit
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-900">
                            ← Retour à la liste
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-600 mb-4">{{ $product->description ?? 'Aucune description' }}</p>
                            
                            <div class="mb-4">
                                <span class="font-semibold">Catégorie :</span>
                                <span class="text-blue-600 ml-2">{{ $product->category->name }}</span>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="mb-3">
                                <span class="font-semibold">Prix :</span>
                                <span class="text-green-600 font-bold text-xl ml-2">{{ number_format($product->price, 2) }} €</span>
                            </div>
                            
                            <div class="mb-3">
                                <span class="font-semibold">Quantité en stock :</span>
                                <span class="text-xl ml-2 {{ $product->quantity > 10 ? 'text-green-600' : ($product->quantity > 0 ? 'text-yellow-600' : 'text-red-600') }}">
                                    {{ $product->quantity }}
                                </span>
                                @if($product->quantity == 0)
                                    <span class="text-red-500 text-sm ml-2">(Rupture de stock)</span>
                                @elseif($product->quantity <= 10)
                                    <span class="text-yellow-500 text-sm ml-2">(Stock faible)</span>
                                @endif
                            </div>
                            
                            <div class="mb-3">
                                <span class="font-semibold">Créé le :</span>
                                <span class="ml-2">{{ $product->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            
                            <div class="mb-3">
                                <span class="font-semibold">Mis à jour le :</span>
                                <span class="ml-2">{{ $product->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex space-x-4">
                        <a href="{{ route('products.edit', $product) }}" 
                           class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Modifier
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection