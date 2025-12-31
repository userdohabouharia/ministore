<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Vérifier si l'utilisateur est authentifié
        if (!$user) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter pour accéder au tableau de bord.');
        }
        
        $stats = [
            'orders' => [
                'count' => $user->orders()->count(),
                'recent' => $user->orders()
                    ->with('customer')
                    ->latest()
                    ->take(5)
                    ->get(),
                'pending' => $user->orders()->where('status', 'pending')->count(),
                'completed' => $user->orders()->where('status', 'completed')->count(),
                'total_sales' => $user->orders()->sum('total_amount'),
            ],
            'products' => [
                'count' => $user->products()->count(),
                'recent' => $user->products()
                    ->with('category')
                    ->latest()
                    ->take(5)
                    ->get(),
                'low_stock' => $user->products()->where('quantity', '<=', 5)->count(),
                'out_of_stock' => $user->products()->where('quantity', '<=', 0)->count(),
            ],
            'customers' => [
                'count' => $user->customers()->count(),
                'recent' => $user->customers()
                    ->latest()
                    ->take(5)
                    ->get(),
                'top' => $user->customers()
                    ->withCount('orders')
                    ->orderBy('orders_count', 'desc')
                    ->take(5)
                    ->get(),
            ],
            'categories' => [
                'count' => $user->categories()->count(),
                'recent' => $user->categories()
                    ->latest()
                    ->take(5)
                    ->get(),
                'with_products' => $user->categories()
                    ->has('products')
                    ->count(),
                'without_products' => $user->categories()
                    ->doesntHave('products')
                    ->count(),
            ],
        ];

        // Retourner la vue avec les en-têtes appropriés
        $response = response()->view('dashboard', compact('stats'));
        
        // Ajouter les en-têtes de contrôle de cache
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        
        return $response;
    }
}
