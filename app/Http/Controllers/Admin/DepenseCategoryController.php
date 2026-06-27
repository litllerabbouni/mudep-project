<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DepenseCategory;
use Illuminate\Http\Request;

class DepenseCategoryController extends Controller
{
    public function index()
    {
        $categories = DepenseCategory::orderBy('ordre')->orderBy('libelle')->paginate(15);
        return view('admin.depense-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.depense-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:depense_categories,code',
            'libelle' => 'required|string|max:255',
            'ordre' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['ordre'] = $validated['ordre'] ?? 0;
        DepenseCategory::create($validated);
        return redirect()->route('admin.depense-categories.index')->with('success', 'Catégorie de dépense créée.');
    }

    public function show(DepenseCategory $depense_category)
    {
        $depense_category->loadCount('depenses');
        return view('admin.depense-categories.show', compact('depense_category'));
    }

    public function edit(DepenseCategory $depense_category)
    {
        return view('admin.depense-categories.edit', compact('depense_category'));
    }

    public function update(Request $request, DepenseCategory $depense_category)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:depense_categories,code,' . $depense_category->id,
            'libelle' => 'required|string|max:255',
            'ordre' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['ordre'] = $validated['ordre'] ?? 0;
        $depense_category->update($validated);
        return redirect()->route('admin.depense-categories.index')->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(DepenseCategory $depense_category)
    {
        if ($depense_category->depenses()->exists()) {
            return redirect()->back()->with('error', 'Impossible : des dépenses existent pour cette catégorie.');
        }
        $depense_category->delete();
        return redirect()->route('admin.depense-categories.index')->with('success', 'Catégorie supprimée.');
    }
}
