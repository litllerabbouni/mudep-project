<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Depense;
use App\Models\DepenseCategory;
use Illuminate\Http\Request;

class DepenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Depense::with('category');
        if ($request->filled('category_id')) {
            $query->where('depense_category_id', $request->category_id);
        }
        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->to);
        }
        $depenses = $query->latest('date')->paginate(15)->withQueryString();
        $categories = DepenseCategory::orderBy('ordre')->get();
        return view('admin.depenses.index', compact('depenses', 'categories'));
    }

    public function create()
    {
        $categories = DepenseCategory::where('is_active', true)->orderBy('ordre')->get();
        return view('admin.depenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'depense_category_id' => 'required|exists:depense_categories,id',
            'montant' => 'required|numeric|min:0',
            'date' => 'required|date',
            'reference' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);
        $validated['enregistre_par'] = auth()->id();
        Depense::create($validated);
        return redirect()->route('admin.depenses.index')->with('success', 'Dépense enregistrée.');
    }

    public function show(Depense $depense)
    {
        $depense->load(['category', 'enregistrePar']);
        return view('admin.depenses.show', compact('depense'));
    }

    public function edit(Depense $depense)
    {
        $categories = DepenseCategory::where('is_active', true)->orderBy('ordre')->get();
        return view('admin.depenses.edit', compact('depense', 'categories'));
    }

    public function update(Request $request, Depense $depense)
    {
        $validated = $request->validate([
            'depense_category_id' => 'required|exists:depense_categories,id',
            'montant' => 'required|numeric|min:0',
            'date' => 'required|date',
            'reference' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);
        $depense->update($validated);
        return redirect()->route('admin.depenses.index')->with('success', 'Dépense mise à jour.');
    }

    public function destroy(Depense $depense)
    {
        $depense->delete();
        return redirect()->route('admin.depenses.index')->with('success', 'Dépense supprimée.');
    }
}
