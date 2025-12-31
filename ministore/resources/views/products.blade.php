@extends('layouts.dashboard')

@section('title', 'Gestion des Produits')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Liste des produits</h2>
        <a href="{{ route('products.create') }}" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">
            <i class="fas fa-plus mr-2"></i>Ajouter un produit
        </a>
    </div>
    <!-- Add your products content here -->
    <p>Contenu de la page Produits</p>
</div>
@endsection
