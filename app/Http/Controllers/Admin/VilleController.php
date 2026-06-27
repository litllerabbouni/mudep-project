<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotisation;
use App\Models\Region;
use App\Models\Ville;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VilleController extends Controller
{
    public function index(Request $request)
    {
        $query = Ville::with('region');
        if ($request->filled('region_id')) {
            $query->where('region_id', $request->region_id);
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $villes = $query->orderBy('name')->paginate(15)->withQueryString();
        $regions = Region::orderBy('name')->get();
        return view('admin.villes.index', compact('villes', 'regions'));
    }

    public function create()
    {
        $regions = Region::orderBy('name')->get();
        return view('admin.villes.create', compact('regions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'region_id' => 'required|exists:regions,id',
            'name' => 'required|string|max:255',
        ]);
        $validated['slug'] = Str::slug($validated['name']) . '-' . $validated['region_id'];
        Ville::create($validated);
        return redirect()->route('admin.villes.index')->with('success', 'Ville créée.');
    }

    public function show(Ville $ville)
    {
        $ville->load('region');
        $ville->loadCount('members');
        $ville->load(['members' => function ($query) {
            $query->withSum(
                ['cotisations as total_cotisations' => fn ($q) => $q->where('statut', Cotisation::STATUT_VALIDE)],
                'montant'
            )->orderBy('lastname')->orderBy('firstname');
        }]);
        $totalCotisationsVille = $ville->members->sum(fn ($m) => (float) ($m->total_cotisations ?? 0));
        return view('admin.villes.show', compact('ville', 'totalCotisationsVille'));
    }

    public function edit(Ville $ville)
    {
        $regions = Region::orderBy('name')->get();
        return view('admin.villes.edit', compact('ville', 'regions'));
    }

    public function update(Request $request, Ville $ville)
    {
        $validated = $request->validate([
            'region_id' => 'required|exists:regions,id',
            'name' => 'required|string|max:255',
        ]);
        $validated['slug'] = Str::slug($validated['name']) . '-' . $validated['region_id'];
        $ville->update($validated);
        return redirect()->route('admin.villes.index')->with('success', 'Ville mise à jour.');
    }

    public function destroy(Ville $ville)
    {
        if ($ville->members()->exists()) {
            return redirect()->back()->with('error', 'Impossible : des membres sont rattachés à cette ville.');
        }
        $ville->delete();
        return redirect()->route('admin.villes.index')->with('success', 'Ville supprimée.');
    }
}
