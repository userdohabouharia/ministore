@extends('layouts.dashboard')

@section('title', 'Tableau de bord')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Tableau de bord</h2>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Cartes de statistiques -->
                    <!-- Styles pour les animations -->
                    <style>
                        @keyframes float {
                            0% { transform: translateY(0px); }
                            50% { transform: translateY(-5px); }
                            100% { transform: translateY(0px); }
                        }
                        @keyframes pulse {
                            0% { transform: scale(1); }
                            50% { transform: scale(1.05); }
                            100% { transform: scale(1); }
                        }
                        .stat-card {
                            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                            position: relative;
                            overflow: hidden;
                        }
                        .stat-card::before {
                            content: '';
                            position: absolute;
                            top: 0;
                            left: 0;
                            right: 0;
                            height: 4px;
                            background: linear-gradient(90deg, #ef4444, #f59e0b);
                            transform: scaleX(0);
                            transform-origin: left;
                            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
                        }
                        .stat-card:hover::before {
                            transform: scaleX(1);
                        }
                        .stat-icon {
                            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                        }
                        .stat-card:hover .stat-icon {
                            animation: pulse 1.5s infinite;
                        }
                        .stat-number {
                            position: relative;
                            display: inline-block;
                        }
                        .stat-number::after {
                            content: '';
                            position: absolute;
                            bottom: -2px;
                            left: 0;
                            width: 100%;
                            height: 2px;
                            background: currentColor;
                            transform: scaleX(0);
                            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                        }
                        .stat-card:hover .stat-number::after {
                            transform: scaleX(1);
                        }
                        .stat-badge {
                            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                        }
                        .stat-badge:hover {
                            transform: translateY(-2px);
                            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                        }
                    </style>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Carte Commandes -->
                        <div class="stat-card group relative bg-gradient-to-br from-red-50 to-white rounded-xl shadow-lg overflow-hidden border border-red-100 hover:shadow-2xl hover:-translate-y-2 hover:border-red-200">
                            <div class="absolute inset-0 bg-gradient-to-br from-red-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute -right-10 -top-10 w-40 h-40 bg-red-100 rounded-full opacity-0 group-hover:opacity-20 transition-all duration-700 group-hover:scale-150"></div>
                            <div class="p-6 relative z-10">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <p class="text-xs font-semibold text-red-500 uppercase tracking-wider mb-2 transition-colors duration-300 group-hover:text-red-600">Commandes</p>
                                        <h3 class="stat-number text-3xl font-bold text-gray-800 mb-4 group-hover:text-red-700 transition-colors duration-300">
                                            <span class="inline-block group-hover:animate-float">{{ $stats['orders']['count'] }}</span>
                                        </h3>
                                        
                                        <div class="space-y-2">
                                            <div class="stat-badge flex items-center justify-between text-sm bg-white/80 backdrop-blur-sm px-3 py-2 rounded-lg group-hover:bg-white/90 transition-all duration-300 border border-red-50 group-hover:border-red-100">
                                                <span class="text-gray-600 group-hover:text-gray-800 transition-colors">En attente</span>
                                                <span class="font-bold text-amber-600 bg-amber-50 px-3 py-1 rounded-full text-xs shadow-inner group-hover:bg-amber-100 group-hover:shadow-md transition-all">
                                                    <span class="inline-block group-hover:animate-bounce">{{ $stats['orders']['pending'] }}</span>
                                                </span>
                                            </div>
                                            <div class="stat-badge flex items-center justify-between text-sm bg-white/80 backdrop-blur-sm px-3 py-2 rounded-lg group-hover:bg-white/90 transition-all duration-300 border border-red-50 group-hover:border-red-100">
                                                <span class="text-gray-600 group-hover:text-gray-800 transition-colors">Terminées</span>
                                                <span class="font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full text-xs shadow-inner group-hover:bg-emerald-100 group-hover:shadow-md transition-all">
                                                    <span class="inline-block group-hover:animate-bounce">{{ $stats['orders']['completed'] }}</span>
                                                </span>
                                            </div>
                                            <div class="mt-3 pt-3 border-t border-red-100 group-hover:border-red-200 transition-colors">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-sm font-medium text-gray-700 group-hover:text-gray-800 transition-colors">CA Total</span>
                                                    <span class="text-base font-bold text-red-600 group-hover:text-red-700 transition-colors flex items-center">
                                                        <span class="inline-block group-hover:animate-pulse">{{ number_format($stats['orders']['total_sales'], 2, ',', ' ') }} €</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="stat-icon ml-4 p-3 rounded-lg bg-white text-red-500 shadow-lg group-hover:bg-gradient-to-br group-hover:from-red-500 group-hover:to-amber-500 group-hover:text-white transition-all duration-500 transform group-hover:rotate-6 group-hover:scale-110">
                                        <i class="fas fa-shopping-cart text-xl"></i>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-red-100">
                                    <a href="{{ route('orders.index') }}" class="group/button inline-flex items-center text-sm font-medium text-red-600 hover:text-red-800 transition-all duration-300">
                                        <span class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-px after:bg-red-600 after:transition-all after:duration-300 group-hover/button:after:w-full">Voir toutes les commandes</span>
                                        <i class="fas fa-arrow-right text-xs ml-2 transition-all duration-300 group-hover/button:ml-3 group-hover/button:animate-bounce-horizontal"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Carte Produits -->
                        <div class="stat-card group relative bg-gradient-to-br from-blue-50 to-white rounded-xl shadow-lg overflow-hidden border border-blue-100 hover:shadow-2xl hover:-translate-y-2 hover:border-blue-200">
                            <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-100 rounded-full opacity-0 group-hover:opacity-20 transition-all duration-700 group-hover:scale-150"></div>
                            <div class="p-6 relative z-10">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <p class="text-xs font-semibold text-blue-500 uppercase tracking-wider mb-2 transition-colors duration-300 group-hover:text-blue-600">Produits</p>
                                        <h3 class="stat-number text-3xl font-bold text-gray-800 mb-4 group-hover:text-blue-700 transition-colors duration-300">
                                            <span class="inline-block group-hover:animate-float">{{ $stats['products']['count'] }}</span>
                                        </h3>
                                        
                                        <div class="space-y-2">
                                            <div class="stat-badge flex items-center justify-between text-sm bg-white/80 backdrop-blur-sm px-3 py-2 rounded-lg group-hover:bg-white/90 transition-all duration-300 border border-blue-50 group-hover:border-blue-100">
                                                <span class="text-gray-600 group-hover:text-gray-800 transition-colors">En stock critique</span>
                                                <span class="font-bold text-amber-600 bg-amber-50 px-3 py-1 rounded-full text-xs shadow-inner group-hover:bg-amber-100 group-hover:shadow-md transition-all">
                                                    <span class="inline-block group-hover:animate-bounce">{{ $stats['products']['low_stock'] }}</span>
                                                </span>
                                            </div>
                                            <div class="stat-badge flex items-center justify-between text-sm bg-white/80 backdrop-blur-sm px-3 py-2 rounded-lg group-hover:bg-white/90 transition-all duration-300 border border-blue-50 group-hover:border-blue-100">
                                                <span class="text-gray-600 group-hover:text-gray-800 transition-colors">En rupture</span>
                                                <span class="font-bold text-red-500 bg-red-50 px-3 py-1 rounded-full text-xs shadow-inner group-hover:bg-red-100 group-hover:shadow-md transition-all">
                                                    <span class="inline-block group-hover:animate-bounce">{{ $stats['products']['out_of_stock'] }}</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="stat-icon ml-4 p-3 rounded-lg bg-white text-blue-500 shadow-lg group-hover:bg-gradient-to-br group-hover:from-blue-500 group-hover:to-cyan-500 group-hover:text-white transition-all duration-500 transform group-hover:rotate-6 group-hover:scale-110">
                                        <i class="fas fa-boxes text-xl"></i>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-blue-100">
                                    <a href="{{ route('products.index') }}" class="group/button inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800 transition-all duration-300">
                                        <span class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-px after:bg-blue-600 after:transition-all after:duration-300 group-hover/button:after:w-full">Gérer les produits</span>
                                        <i class="fas fa-arrow-right text-xs ml-2 transition-all duration-300 group-hover/button:ml-3 group-hover/button:animate-bounce-horizontal"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Carte Clients -->
                        <div class="stat-card group relative bg-gradient-to-br from-emerald-50 to-white rounded-xl shadow-lg overflow-hidden border border-emerald-100 hover:shadow-2xl hover:-translate-y-2 hover:border-emerald-200">
                            <div class="absolute inset-0 bg-gradient-to-br from-emerald-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute -right-10 -top-10 w-40 h-40 bg-emerald-100 rounded-full opacity-0 group-hover:opacity-20 transition-all duration-700 group-hover:scale-150"></div>
                            <div class="p-6 relative z-10">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <p class="text-xs font-semibold text-emerald-500 uppercase tracking-wider mb-2 transition-colors duration-300 group-hover:text-emerald-600">Clients</p>
                                        <h3 class="stat-number text-3xl font-bold text-gray-800 mb-4 group-hover:text-emerald-700 transition-colors duration-300">
                                            <span class="inline-block group-hover:animate-float">{{ $stats['customers']['count'] }}</span>
                                        </h3>
                                        
                                        <div class="space-y-2">
                                            @if($stats['customers']['top']->isNotEmpty())
                                                @foreach($stats['customers']['top']->take(2) as $customer)
                                                    <div class="stat-badge flex items-center justify-between text-sm bg-white/80 backdrop-blur-sm px-3 py-2 rounded-lg group-hover:bg-white/90 transition-all duration-300 border border-emerald-50 group-hover:border-emerald-100">
                                                        <span class="text-gray-600 group-hover:text-gray-800 transition-colors truncate pr-2" title="{{ $customer->name }}">{{ $customer->name }}</span>
                                                        <span class="font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full text-xs shadow-inner group-hover:bg-emerald-100 group-hover:shadow-md transition-all">
                                                            <span class="inline-block group-hover:animate-bounce">{{ $customer->orders_count }} cmd</span>
                                                        </span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="text-sm text-gray-500 italic bg-white/80 backdrop-blur-sm px-3 py-2 rounded-lg border border-emerald-50 group-hover:border-emerald-100 transition-colors">Aucun client avec commande</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="stat-icon ml-4 p-3 rounded-lg bg-white text-emerald-500 shadow-lg group-hover:bg-gradient-to-br group-hover:from-emerald-500 group-hover:to-teal-400 group-hover:text-white transition-all duration-500 transform group-hover:rotate-6 group-hover:scale-110">
                                        <i class="fas fa-users text-xl"></i>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-emerald-100">
                                    <a href="{{ route('customers.index') }}" class="group/button inline-flex items-center text-sm font-medium text-emerald-600 hover:text-emerald-800 transition-all duration-300">
                                        <span class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-px after:bg-emerald-600 after:transition-all after:duration-300 group-hover/button:after:w-full">Voir tous les clients</span>
                                        <i class="fas fa-arrow-right text-xs ml-2 transition-all duration-300 group-hover/button:ml-3 group-hover/button:animate-bounce-horizontal"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Carte Catégories -->
                        <div class="stat-card group relative bg-gradient-to-br from-purple-50 to-white rounded-xl shadow-lg overflow-hidden border border-purple-100 hover:shadow-2xl hover:-translate-y-2 hover:border-purple-200">
                            <div class="absolute inset-0 bg-gradient-to-br from-purple-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute -right-10 -top-10 w-40 h-40 bg-purple-100 rounded-full opacity-0 group-hover:opacity-20 transition-all duration-700 group-hover:scale-150"></div>
                            <div class="p-6 relative z-10">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <p class="text-xs font-semibold text-purple-500 uppercase tracking-wider mb-2 transition-colors duration-300 group-hover:text-purple-600">Catégories</p>
                                        <h3 class="stat-number text-3xl font-bold text-gray-800 mb-4 group-hover:text-purple-700 transition-colors duration-300">
                                            <span class="inline-block group-hover:animate-float">{{ $stats['categories']['count'] }}</span>
                                        </h3>
                                        
                                        <div class="space-y-2">
                                            <div class="stat-badge flex items-center justify-between text-sm bg-white/80 backdrop-blur-sm px-3 py-2 rounded-lg group-hover:bg-white/90 transition-all duration-300 border border-purple-50 group-hover:border-purple-100">
                                                <span class="text-gray-600 group-hover:text-gray-800 transition-colors">Avec produits</span>
                                                <span class="font-bold text-purple-600 bg-purple-50 px-3 py-1 rounded-full text-xs shadow-inner group-hover:bg-purple-100 group-hover:shadow-md transition-all">
                                                    <span class="inline-block group-hover:animate-bounce">{{ $stats['categories']['with_products'] }}</span>
                                                </span>
                                            </div>
                                            <div class="stat-badge flex items-center justify-between text-sm bg-white/80 backdrop-blur-sm px-3 py-2 rounded-lg group-hover:bg-white/90 transition-all duration-300 border border-purple-50 group-hover:border-purple-100">
                                                <span class="text-gray-600 group-hover:text-gray-800 transition-colors">Sans produits</span>
                                                <span class="font-bold text-gray-500 bg-gray-50 px-3 py-1 rounded-full text-xs shadow-inner group-hover:bg-gray-100 group-hover:shadow-md transition-all">
                                                    <span class="inline-block group-hover:animate-bounce">{{ $stats['categories']['without_products'] }}</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="stat-icon ml-4 p-3 rounded-lg bg-white text-purple-500 shadow-lg group-hover:bg-gradient-to-br group-hover:from-purple-500 group-hover:to-fuchsia-500 group-hover:text-white transition-all duration-500 transform group-hover:rotate-6 group-hover:scale-110">
                                        <i class="fas fa-tags text-xl"></i>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-purple-100">
                                    <a href="{{ route('categories.index') }}" class="group/button inline-flex items-center text-sm font-medium text-purple-600 hover:text-purple-800 transition-all duration-300">
                                        <span class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-px after:bg-purple-600 after:transition-all after:duration-300 group-hover/button:after:w-full">Gérer les catégories</span>
                                        <i class="fas fa-arrow-right text-xs ml-2 transition-all duration-300 group-hover/button:ml-3 group-hover/button:animate-bounce-horizontal"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <style>
                        @keyframes bounce-horizontal {
                            0%, 100% { transform: translateX(0); }
                            50% { transform: translateX(3px); }
                        }
                        .animate-bounce-horizontal {
                            animation: bounce-horizontal 1s infinite;
                        }
                        .stat-card:hover {
                            transform: translateY(-5px) !important;
                        }
                    </style>

                    <!-- Dernières commandes -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6 border border-gray-100 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gradient-to-r from-blue-50 to-indigo-50">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <i class="fas fa-shopping-bag text-indigo-600 mr-2"></i>
                                Dernières commandes
                            </h3>
                            <a href="{{ route('orders.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors flex items-center">
                                Voir tout <i class="fas fa-arrow-right ml-1 text-xs"></i>
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N° Commande</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($stats['orders']['recent'] as $order)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $order->id }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $order->customer->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ number_format($order->total, 2, ',', ' ') }} €</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                                        'processing' => 'bg-blue-100 text-blue-800',
                                                        'completed' => 'bg-green-100 text-green-800',
                                                        'cancelled' => 'bg-red-100 text-red-800',
                                                        'default' => 'bg-gray-100 text-gray-800'
                                                    ];
                                                    $statusColor = $statusColors[$order->status] ?? $statusColors['default'];
                                                @endphp
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColor }}">
                                                    {{ $order->status_label }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-900 mr-3 transition-colors" title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('orders.edit', $order) }}" class="text-blue-600 hover:text-blue-900 mr-3 transition-colors" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-8 text-center">
                                                <div class="text-gray-500 mb-3">
                                                    <i class="fas fa-inbox text-4xl text-gray-300 mb-2"></i>
                                                    <p class="text-sm">Aucune commande récente</p>
                                                </div>
                                                <a href="{{ route('orders.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                    <i class="fas fa-plus mr-2"></i> Créer une commande
                                                </a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Produits en faible stock -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gradient-to-r from-amber-50 to-orange-50">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <i class="fas fa-exclamation-triangle text-amber-600 mr-2"></i>
                                Produits en faible stock
                            </h3>
                            <a href="{{ route('products.index') }}" class="text-sm font-medium text-amber-600 hover:text-amber-800 transition-colors flex items-center">
                                Voir tout <i class="fas fa-arrow-right ml-1 text-xs"></i>
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catégorie</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @php
                                        $lowStockProducts = auth()->user()->products()
                                            ->where('quantity', '<=', 5)
                                            ->with('category')
                                            ->latest()
                                            ->take(5)
                                            ->get();
                                    @endphp
                                    @forelse($lowStockProducts as $product)
                                        @php
                                            // Éviter la division par zéro
                                            $stockPercentage = $product->stock_alert > 0 
                                                ? ($product->quantity / $product->stock_alert) * 100 
                                                : 0;
                                            $stockColor = $product->quantity == 0 
                                                ? 'bg-red-500' 
                                                : ($stockPercentage < 30 
                                                    ? 'bg-amber-400' 
                                                    : 'bg-emerald-500');
                                            $textColor = $product->quantity == 0 ? 'text-red-800' : 'text-gray-900';
                                            $bgColor = $product->quantity == 0 ? 'bg-red-50' : 'bg-white';
                                        @endphp
                                        <tr class="hover:bg-gray-50 transition-colors {{ $bgColor }}">
                                            <td class="px-6 py-4">
                                                <div class="flex items-center">
                                                    @if($product->image)
                                                        <div class="flex-shrink-0 h-10 w-10 rounded-md overflow-hidden">
                                                            <img class="h-full w-full object-cover" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                                        </div>
                                                    @else
                                                        <div class="flex-shrink-0 h-10 w-10 rounded-md bg-gray-100 flex items-center justify-center text-gray-400">
                                                            <i class="fas fa-box text-lg"></i>
                                                        </div>
                                                    @endif
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium {{ $textColor }}">{{ $product->name }}</div>
                                                        <div class="text-xs text-gray-500">{{ $product->sku }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $product->reference }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    {{ $product->category->name ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-20 mr-2">
                                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                                            <div class="h-2 rounded-full {{ $stockColor }}" 
                                                                style="width: {{ min($stockPercentage, 100) }}%">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="text-sm font-medium {{ $textColor }}">
                                                        {{ $product->quantity }}
                                                        <span class="text-xs text-gray-500">/ {{ $product->stock_alert }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ number_format($product->price, 2, ',', ' ') }} €
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:text-indigo-900 mr-3 transition-colors" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:text-blue-900 transition-colors" title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-8 text-center">
                                                <div class="text-gray-500 mb-3">
                                                    <i class="fas fa-check-circle text-4xl text-green-400 mb-2"></i>
                                                    <p class="text-sm">Tous les produits sont en stock</p>
                                                </div>
                                                <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                    <i class="fas fa-plus mr-2"></i> Ajouter un produit
                                                </a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
    
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
    
    .progress {
        min-width: 80px;
    }
    
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
</style>
@endpush

@push('scripts')
<script>
    // Mettre à jour les compteurs avec une animation
    document.addEventListener('DOMContentLoaded', function() {
        // Animation des compteurs
        const counters = document.querySelectorAll('.counter');
        const speed = 200; // La vitesse de l'animation
        
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const increment = target / speed;
            
            if (count < target) {
                const updateCount = () => {
                    const displayCount = Math.ceil(count + increment);
                    if (displayCount < target) {
                        counter.innerText = displayCount.toLocaleString();
                        setTimeout(updateCount, 1);
                    } else {
                        counter.innerText = target.toLocaleString();
                    }
                };
                updateCount();
            }
        });
    });
</script>
@endpush
@endsection