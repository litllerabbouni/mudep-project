<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotisation;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RegionController extends Controller
{
    public function index(Request $request)
    {
        $query = Region::query();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('name', 'like', "%{$s}%")->orWhere('slug', 'like', "%{$s}%");
        }
        $regions = $query->orderBy('name')->paginate(15)->withQueryString();
        return view('admin.regions.index', compact('regions'));
    }

    public function create()
    {
        return view('admin.regions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $validated['slug'] = Str::slug($validated['name']);
        Region::create($validated);
        return redirect()->route('admin.regions.index')->with('success', 'Région créée.');
    }

    public function show(Region $region)
    {
        $region->loadCount('villes', 'members');
        $region->load(['members' => function ($query) {
            $query->withSum(
                ['cotisations as total_cotisations' => fn ($q) => $q->where('statut', Cotisation::STATUT_VALIDE)],
                'montant'
            )->orderBy('lastname')->orderBy('firstname');
        }]);
        $totalCotisationsRegion = $region->members->sum(fn ($m) => (float) ($m->total_cotisations ?? 0));
        return view('admin.regions.show', compact('region', 'totalCotisationsRegion'));
    }

    public function edit(Region $region)
    {
        return view('admin.regions.edit', compact('region'));
    }

    public function update(Request $request, Region $region)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $validated['slug'] = Str::slug($validated['name']);
        $region->update($validated);
        return redirect()->route('admin.regions.index')->with('success', 'Région mise à jour.');
    }

    public function destroy(Region $region)
    {
        if ($region->villes()->exists()) {
            return redirect()->back()->with('error', 'Impossible : des villes sont rattachées à cette région.');
        }
        $region->delete();
        return redirect()->route('admin.regions.index')->with('success', 'Région supprimée.');
    }
}
