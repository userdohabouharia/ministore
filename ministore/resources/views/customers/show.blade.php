@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Détails du Client
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <a href="{{ route('customers.index') }}" class="text-blue-600 hover:text-blue-900">
                            ← Retour à la liste
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $customer->name }}</h3>
                            
                            <div class="mb-4">
                                <span class="font-semibold">Email :</span>
                                <span class="ml-2 text-blue-600">{{ $customer->email }}</span>
                            </div>
                            
                            <div class="mb-4">
                                <span class="font-semibold">Téléphone :</span>
                                <span class="ml-2">{{ $customer->phone ?? 'Non renseigné' }}</span>
                            </div>
                            
                            <div class="mb-4">
                                <span class="font-semibold">Adresse :</span>
                                <p class="mt-1 text-gray-600">{{ $customer->address ?? 'Non renseignée' }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <span class="font-semibold">Client depuis :</span>
                                <span class="ml-2">{{ $customer->created_at->format('d/m/Y') }}</span>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="text-lg font-semibold mb-3">Commandes du client :</h4>
                            @if($customer->orders->count() > 0)
                                <div class="space-y-3">
                                    @foreach($customer->orders as $order)
                                        <div class="bg-gray-50 p-3 rounded">
                                            <div class="flex justify-between">
                                                <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                                    Commande #{{ $order->id }}
                                                </a>
                                                <span class="text-sm px-2 py-1 rounded {{ 
                                                    $order->status == 'completed' ? 'bg-green-100 text-green-800' : 
                                                    ($order->status == 'processing' ? 'bg-yellow-100 text-yellow-800' : 
                                                    ($order->status == 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))
                                                }}">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </div>
                                            <div class="text-sm text-gray-600">
                                                Total : {{ number_format($order->total_amount, 2) }} €
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ $order->created_at->format('d/m/Y H:i') }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500">Ce client n'a pas encore passé de commande.</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-8 flex space-x-4">
                        <a href="{{ route('customers.edit', $customer) }}" 
                           class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Modifier
                        </a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection