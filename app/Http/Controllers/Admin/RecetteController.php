<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recette;
use App\Models\RecetteCategory;
use Illuminate\Http\Request;

class RecetteController extends Controller
{
    public function index(Request $request)
    {
        $query = Recette::with('category');
        if ($request->filled('category_id')) {
            $query->where('recette_category_id', $request->category_id);
        }
        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->to);
        }
        $recettes = $query->latest('date')->paginate(15)->withQueryString();
        $categories = RecetteCategory::whereNotIn('code', RecetteCategory::codesExclusDesRecettes())
            ->orderBy('ordre')
            ->get();
        return view('admin.recettes.index', compact('recettes', 'categories'));
    }

    public function create()
    {
        $categories = RecetteCategory::where('is_active', true)
            ->whereNotIn('code', RecetteCategory::codesExclusDesRecettes())
            ->orderBy('ordre')
            ->get();
        return view('admin.recettes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $forbiddenIds = RecetteCategory::whereIn('code', RecetteCategory::codesExclusDesRecettes())
            ->pluck('id')
            ->implode(',');

        $rules = [
            'recette_category_id' => ['required', 'exists:recette_categories,id'],
            'montant' => 'required|numeric|min:0',
            'date' => 'required|date',
            'reference' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ];

        if ($forbiddenIds !== '') {
            $rules['recette_category_id'][] = 'not_in:'.$forbiddenIds;
        }

        $validated = $request->validate($rules);
        $validated['enregistre_par'] = auth()->id();
        Recette::create($validated);
        return redirect()->route('admin.recettes.index')->with('success', 'Recette enregistrée.');
    }

    public function show(Recette $recette)
    {
        $recette->load(['category', 'enregistrePar']);
        return view('admin.recettes.show', compact('recette'));
    }

    public function edit(Recette $recette)
    {
        $categories = RecetteCategory::where('is_active', true)
            ->whereNotIn('code', RecetteCategory::codesExclusDesRecettes())
            ->orderBy('ordre')
            ->get();
        return view('admin.recettes.edit', compact('recette', 'categories'));
    }

    public function update(Request $request, Recette $recette)
    {
        $forbiddenIds = RecetteCategory::whereIn('code', RecetteCategory::codesExclusDesRecettes())
            ->pluck('id')
            ->implode(',');

        $rules = [
            'recette_category_id' => ['required', 'exists:recette_categories,id'],
            'montant' => 'required|numeric|min:0',
            'date' => 'required|date',
            'reference' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ];

        if ($forbiddenIds !== '') {
            $rules['recette_category_id'][] = 'not_in:'.$forbiddenIds;
        }

        $validated = $request->validate($rules);
        $recette->update($validated);
        return redirect()->route('admin.recettes.index')->with('success', 'Recette mise à jour.');
    }

    public function destroy(Recette $recette)
    {
        $recette->delete();
        return redirect()->route('admin.recettes.index')->with('success', 'Recette supprimée.');
    }
}
