<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RecetteCategory;
use Illuminate\Http\Request;

class RecetteCategoryController extends Controller
{
    public function index()
    {
        $categories = RecetteCategory::orderBy('ordre')->orderBy('libelle')->paginate(15);
        return view('admin.recette-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.recette-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:recette_categories,code',
            'libelle' => 'required|string|max:255',
            'ordre' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['ordre'] = $validated['ordre'] ?? 0;
        RecetteCategory::create($validated);
        return redirect()->route('admin.recette-categories.index')->with('success', 'Catégorie de recette créée.');
    }

    public function show(RecetteCategory $recette_category)
    {
        $recette_category->loadCount('recettes');
        return view('admin.recette-categories.show', compact('recette_category'));
    }

    public function edit(RecetteCategory $recette_category)
    {
        return view('admin.recette-categories.edit', compact('recette_category'));
    }

    public function update(Request $request, RecetteCategory $recette_category)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:recette_categories,code,' . $recette_category->id,
            'libelle' => 'required|string|max:255',
            'ordre' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['ordre'] = $validated['ordre'] ?? 0;
        $recette_category->update($validated);
        return redirect()->route('admin.recette-categories.index')->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(RecetteCategory $recette_category)
    {
        if ($recette_category->recettes()->exists()) {
            return redirect()->back()->with('error', 'Impossible : des recettes existent pour cette catégorie.');
        }
        $recette_category->delete();
        return redirect()->route('admin.recette-categories.index')->with('success', 'Catégorie supprimée.');
    }
}
