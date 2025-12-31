@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Modifier le Client
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <a href="{{ route('customers.show', $customer) }}" class="text-blue-600 hover:text-blue-900 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Retour aux détails
                        </a>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $customer->name }}</h3>
                        <p class="text-gray-600">Client depuis le {{ $customer->created_at->format('d/m/Y') }}</p>
                    </div>

                    <form method="POST" action="{{ route('customers.update', $customer) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <div class="mb-4">
                                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">
                                        Nom complet *
                                    </label>
                                    <input type="text" name="name" id="name" 
                                           value="{{ old('name', $customer->name) }}"
                                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500"
                                           required>
                                    @error('name')
                                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">
                                        Email *
                                    </label>
                                    <input type="email" name="email" id="email" 
                                           value="{{ old('email', $customer->email) }}"
                                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500"
                                           required>
                                    @error('email')
                                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="phone" class="block text-gray-700 text-sm font-bold mb-2">
                                        Téléphone
                                    </label>
                                    <input type="tel" name="phone" id="phone" 
                                           value="{{ old('phone', $customer->phone) }}"
                                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500">
                                    @error('phone')
                                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <div class="mb-4">
                                    <label for="address" class="block text-gray-700 text-sm font-bold mb-2">
                                        Adresse
                                    </label>
                                    <textarea name="address" id="address" rows="6"
                                              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500">{{ old('address', $customer->address) }}</textarea>
                                    @error('address')
                                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="bg-gray-50 p-4 rounded-lg mt-4">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Informations supplémentaires</h4>
                                    <div class="text-sm text-gray-600 space-y-1">
                                        <div>ID Client : <span class="font-mono">{{ $customer->id }}</span></div>
                                        <div>Commandes passées : <span class="font-semibold">{{ $customer->orders->count() }}</span></div>
                                        <div>Dernière commande : 
                                            @if($customer->orders->count() > 0)
                                                <span class="font-semibold">{{ $customer->orders->first()->created_at->format('d/m/Y') }}</span>
                                            @else
                                                <span class="text-gray-400">Aucune commande</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                            <div class="flex space-x-4">
                                <button type="submit" 
                                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-150 ease-in-out flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Mettre à jour
                                </button>
                                
                                <button type="button" 
                                        onclick="if(confirm('Êtes-vous sûr de vouloir supprimer ce client ? Toutes ses commandes seront également supprimées.')) document.getElementById('deleteForm').submit();"
                                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-150 ease-in-out flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Supprimer
                                </button>
                            </div>
                            
                            <a href="{{ route('customers.index') }}" 
                               class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-150 ease-in-out">
                                Annuler
                            </a>
                        </div>
                    </form>

                    <!-- Formulaire de suppression caché -->
                    <form id="deleteForm" action="{{ route('customers.destroy', $customer) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Formatage automatique du téléphone
            const phoneInput = document.getElementById('phone');
            
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                
                if (value.length > 0) {
                    if (value.length <= 2) {
                        value = '+33 ' + value;
                    } else if (value.length <= 3) {
                        value = '+33 ' + value.substring(2);
                    } else if (value.length <= 5) {
                        value = '+33 ' + value.substring(2, 3) + ' ' + value.substring(3);
                    } else if (value.length <= 7) {
                        value = '+33 ' + value.substring(2, 3) + ' ' + value.substring(3, 5) + ' ' + value.substring(5);
                    } else if (value.length <= 9) {
                        value = '+33 ' + value.substring(2, 3) + ' ' + value.substring(3, 5) + ' ' + value.substring(5, 7) + ' ' + value.substring(7);
                    } else {
                        value = '+33 ' + value.substring(2, 3) + ' ' + value.substring(3, 5) + ' ' + value.substring(5, 7) + ' ' + value.substring(7, 9) + ' ' + value.substring(9);
                    }
                }
                
                e.target.value = value;
            });
        });
    </script>
@endsection