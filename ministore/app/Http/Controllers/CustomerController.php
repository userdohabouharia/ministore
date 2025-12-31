<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
  public function index()
  {
      $customers = Customer::where('user_id', auth()->id())
          ->withCount('orders')
          ->latest()
          ->paginate(10);
          
      return view('customers.index', compact('customers'));
  }
    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Client créé avec succès.');
    }

   public function show(Customer $customer)
   {
       // Vérifier que l'utilisateur peut voir ce client
       if ($customer->user_id !== auth()->id()) {
           abort(403, 'Accès non autorisé.');
       }
       
       $customer->load(['orders' => function($query) {
           $query->where('user_id', auth()->id())->latest();
       }]);
       
       return view('customers.show', compact('customer'));
   }

    public function edit(Customer $customer)
    {
        // Vérifier que l'utilisateur peut modifier ce client
        if ($customer->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }
        
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        // Vérifier que l'utilisateur peut modifier ce client
        if ($customer->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Client mis à jour avec succès.');
    }

    public function destroy(Customer $customer)
    {
        // Vérifier que l'utilisateur peut supprimer ce client
        if ($customer->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Client supprimé avec succès.');
    }
}