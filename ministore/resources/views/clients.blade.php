@extends('layouts.dashboard')

@section('title', 'Gestion des Clients')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Liste des clients</h2>
        <a href="#" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">
            Ajouter un client
        </a>
    </div>
    <!-- Add your clients content here -->
    <p>Contenu de la page Clients</p>
</div>
@endsection
