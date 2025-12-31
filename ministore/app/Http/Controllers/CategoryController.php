<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
            
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,NULL,id,user_id,' . auth()->id(),
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    public function show(Category $category)
    {
        // Vérifier que l'utilisateur peut voir cette catégorie
        if ($category->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }
        
        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        // Vérifier que l'utilisateur peut modifier cette catégorie
        if ($category->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }
        
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        // Vérifier que l'utilisateur peut modifier cette catégorie
        if ($category->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id . ',id,user_id,' . auth()->id(),
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function destroy(Category $category)
    {
        // Vérifier que l'utilisateur peut supprimer cette catégorie
        if ($category->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        // Vérifier si la catégorie est utilisée par des produits
        if ($category->products()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie car elle est utilisée par des produits.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}