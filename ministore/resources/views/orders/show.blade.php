@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Détails de la Commande
    </h2>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-900">
                            ← Retour à la liste
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Commande #{{ $order->id }}</h3>
                            
                            <div class="mb-4">
                                <span class="font-semibold">Client :</span>
                                <a href="{{ route('customers.show', $order->customer) }}" class="text-blue-600 hover:text-blue-900 ml-2">
                                    {{ $order->customer->name }}
                                </a>
                            </div>
                            
                            <div class="mb-4">
                                <span class="font-semibold">Email :</span>
                                <span class="ml-2">{{ $order->customer->email }}</span>
                            </div>
                            
                            <div class="mb-4">
                                <span class="font-semibold">Statut :</span>
                                <span class="ml-2 px-3 py-1 text-sm rounded-full {{ 
                                    $order->status == 'completed' ? 'bg-green-100 text-green-800' : 
                                    ($order->status == 'processing' ? 'bg-yellow-100 text-yellow-800' : 
                                    ($order->status == 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))
                                }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="mb-3">
                                <span class="font-semibold">Date de création :</span>
                                <span class="ml-2">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            
                            <div class="mb-3">
                                <span class="font-semibold">Dernière mise à jour :</span>
                                <span class="ml-2">{{ $order->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                            
                            <div class="text-2xl font-bold text-green-600 mt-4">
                                Total : {{ number_format($order->total_amount, 2) }} €
                            </div>
                        </div>
                    </div>

                    <h4 class="text-lg font-semibold mb-4">Produits commandés :</h4>
                    
                    @if($order->orderItems->count() > 0)
                        <div class="overflow-x-auto mb-8">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix unitaire</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sous-total</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($order->orderItems as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('products.show', $item->product) }}" class="text-blue-600 hover:text-blue-900">
                                                {{ $item->product->name }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($item->unit_price, 2) }} €</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->quantity }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($item->subtotal, 2) }} €</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50">
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-right font-semibold">Total :</td>
                                        <td class="px-6 py-4 font-bold text-green-600">{{ number_format($order->total_amount, 2) }} €</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 mb-8">Aucun produit dans cette commande.</p>
                    @endif

                    <div class="flex space-x-4">
                        <form action="{{ route('orders.update.status', $order) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <select name="status" class="border rounded py-2 px-3 mr-2" onchange="this.form.submit()">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>En traitement</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Terminée</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                            </select>
                        </form>
                        
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ? Le stock sera restauré.')">
                                Supprimer la commande
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection