<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotisation;
use App\Models\Famille;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FamilleController extends Controller
{
    public function index(Request $request)
    {
        $query = Famille::query();
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }
        $familles = $query->orderBy('nom')->paginate(15)->withQueryString();
        return view('admin.familles.index', compact('familles'));
    }

    public function create()
    {
        return view('admin.familles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
        ]);
        $validated['slug'] = Str::slug($validated['nom']);
        Famille::create($validated);
        return redirect()->route('admin.familles.index')->with('success', 'Famille créée.');
    }

    public function show(Famille $famille)
    {
        $famille->loadCount('members');
        $famille->load(['members' => function ($query) {
            $query->withSum(
                ['cotisations as total_cotisations' => fn ($q) => $q->where('statut', Cotisation::STATUT_VALIDE)],
                'montant'
            )->orderBy('lastname')->orderBy('firstname');
        }]);
        $totalCotisationsFamille = $famille->members->sum(fn ($m) => (float) ($m->total_cotisations ?? 0));
        return view('admin.familles.show', compact('famille', 'totalCotisationsFamille'));
    }

    public function edit(Famille $famille)
    {
        return view('admin.familles.edit', compact('famille'));
    }

    public function update(Request $request, Famille $famille)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
        ]);
        $validated['slug'] = Str::slug($validated['nom']);
        $famille->update($validated);
        return redirect()->route('admin.familles.index')->with('success', 'Famille mise à jour.');
    }

    public function destroy(Famille $famille)
    {
        if ($famille->members()->exists()) {
            return redirect()->back()->with('error', 'Impossible : des membres sont rattachés à cette famille.');
        }
        $famille->delete();
        return redirect()->route('admin.familles.index')->with('success', 'Famille supprimée.');
    }
}
