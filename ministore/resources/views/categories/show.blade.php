@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Détails de la Catégorie
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <a href="{{ route('categories.index') }}" class="text-blue-600 hover:text-blue-900">
                            ← Retour à la liste
                        </a>
                    </div>

                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $category->name }}</h3>
                        <p class="mt-2 text-gray-600">{{ $category->description ?? 'Aucune description' }}</p>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-md font-semibold mb-3">Produits dans cette catégorie :</h4>
                        @if($category->products->count() > 0)
                            <ul class="list-disc pl-5">
                                @foreach($category->products as $product)
                                    <li class="mb-2">
                                        <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:text-blue-900">
                                            {{ $product->name }} - {{ number_format($product->price, 2) }} €
                                        </a>
                                        <span class="text-sm text-gray-500">(Stock: {{ $product->quantity }})</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-500">Aucun produit dans cette catégorie.</p>
                        @endif
                    </div>

                    <div class="flex space-x-4">
                        <a href="{{ route('categories.edit', $category) }}" 
                           class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Modifier
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection