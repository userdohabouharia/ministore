<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('customer')
            ->latest()
            ->paginate(10);
            
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::where('user_id', auth()->id())->get();
        $products = Product::where('user_id', auth()->id())
            ->where('quantity', '>', 0)
            ->get();
            
        return view('orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        // Vérifier le stock pour chaque produit
        foreach ($request->products as $item) {
            $product = Product::find($item['id']);
            if (!$product || $product->quantity < $item['quantity']) {
                return back()->withErrors([
                    'stock' => "Stock insuffisant pour le produit: " . ($product->name ?? 'inconnu')
                ])->withInput();
            }
        }

        // Démarrer une transaction pour assurer l'intégrité des données
        return \DB::transaction(function () use ($request) {
            // Vérifier que le client appartient à l'utilisateur
            $customer = Customer::where('id', $request->customer_id)
                ->where('user_id', auth()->id())
                ->firstOrFail();
                
            // Créer la commande
            $order = Order::create([
                'customer_id' => $customer->id,
                'user_id' => auth()->id(),
                'status' => 'pending',
                'total_amount' => 0,
            ]);

            $totalAmount = 0;

            // Ajouter les produits à la commande
            foreach ($request->products as $item) {
                $product = Product::find($item['id']);
                $quantity = $item['quantity'];
                $subtotal = $product->price * $quantity;
                
                $orderItem = new OrderItem([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ]);
                
                $order->orderItems()->save($orderItem);
                $totalAmount += $subtotal;

                // Mettre à jour le stock
                if (!$product->decreaseStock($quantity)) {
                    throw new \Exception("Stock insuffisant pour le produit: {$product->name}");
                }
            }

            // Mettre à jour le montant total de la commande
            $order->update(['total_amount' => $totalAmount]);

            return redirect()->route('orders.index')
                ->with('success', 'Commande créée avec succès.');
        });
    }

    public function show(Order $order)
    {
        // Vérifier que l'utilisateur peut voir cette commande
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }
        
        $order->load(['orderItems.product', 'customer']);
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        // Vérifier que l'utilisateur peut modifier cette commande
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }
        
        $customers = Customer::where('user_id', auth()->id())->get();
        $products = Product::where('user_id', auth()->id())
            ->where('quantity', '>', 0)
            ->get();
            
        $order->load(['orderItems.product', 'customer']);
        
        return view('orders.edit', compact('order', 'customers', 'products'));
    }

    public function update(Request $request, Order $order)
    {
        // Vérifier que l'utilisateur peut modifier cette commande
        if ($order->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé.',
            ], 403);
        }

        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Statut de la commande mis à jour avec succès.',
            'status' => $order->status,
        ]);
    }

    public function destroy(Order $order)
    {
        // Vérifier que l'utilisateur peut annuler cette commande
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        // Annuler la commande (ne pas supprimer pour garder l'historique)
        $order->update(['status' => 'cancelled']);

        return redirect()->route('orders.index')
            ->with('success', 'Commande supprimée avec succès.');
    }
}