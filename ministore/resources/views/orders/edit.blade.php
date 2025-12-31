@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Modifier le Statut de la Commande
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:text-blue-900">
                            ← Retour aux détails
                        </a>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold">Commande #{{ $order->id }}</h3>
                        <p class="text-gray-600">Client : {{ $order->customer->name }}</p>
                        <p class="text-gray-600">Total : {{ number_format($order->total_amount, 2) }} €</p>
                    </div>

                    <form method="POST" action="{{ route('orders.update.status', $order) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-6">
                            <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Statut de la commande</label>
                            <select name="status" id="status" 
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    required>
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>En traitement</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Terminée</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Mettre à jour
                            </button>
                            <a href="{{ route('orders.show', $order) }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection