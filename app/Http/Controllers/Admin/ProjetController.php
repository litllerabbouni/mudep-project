<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjetController extends Controller
{
    public function index(Request $request)
    {
        $query = Projet::query();
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        $projets = $query->orderBy('ordre')->orderBy('titre')->paginate(15)->withQueryString();
        return view('admin.projets.index', compact('projets'));
    }

    public function create()
    {
        return view('admin.projets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:en_cours,prioritaire',
            'montant_prevu' => 'nullable|numeric|min:0',
            'montant_obtenu' => 'nullable|numeric|min:0',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'status' => 'nullable|string|max:30',
            'lieu' => 'nullable|string|max:255',
            'responsable' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:255',
            'ordre' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
        ]);

        $data = $validated;
        unset($data['image'], $data['gallery']);

        $data['slug'] = Str::slug($data['titre']) . '-' . uniqid();
        $data['ordre'] = $data['ordre'] ?? 0;
        $data['status'] = $data['status'] ?? 'en_cours';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('projets', 'public');
        }

        $projet = Projet::create($data);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $file) {
                $path = $file->store('projets/gallery', 'public');
                $projet->medias()->create([
                    'titre' => null,
                    'type' => 'photo',
                    'chemin' => $path,
                    'legende' => null,
                    'ordre' => $index,
                ]);
            }
        }

        return redirect()->route('admin.projets.index')->with('success', 'Projet créé.');
    }

    public function show(Projet $projet)
    {
        return view('admin.projets.show', compact('projet'));
    }

    public function edit(Projet $projet)
    {
        return view('admin.projets.edit', compact('projet'));
    }

    public function update(Request $request, Projet $projet)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:en_cours,prioritaire',
            'montant_prevu' => 'nullable|numeric|min:0',
            'montant_obtenu' => 'nullable|numeric|min:0',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'status' => 'nullable|string|max:30',
            'lieu' => 'nullable|string|max:255',
            'responsable' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:255',
            'ordre' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
        ]);

        $data = $validated;
        unset($data['image'], $data['gallery']);

        if ($request->hasFile('image')) {
            if ($projet->image && Storage::disk('public')->exists($projet->image)) {
                Storage::disk('public')->delete($projet->image);
            }
            $data['image'] = $request->file('image')->store('projets', 'public');
        }

        $projet->update($data);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $file) {
                $path = $file->store('projets/gallery', 'public');
                $projet->medias()->create([
                    'titre' => null,
                    'type' => 'photo',
                    'chemin' => $path,
                    'legende' => null,
                    'ordre' => $index,
                ]);
            }
        }

        return redirect()->route('admin.projets.index')->with('success', 'Projet mis à jour.');
    }

    public function destroy(Projet $projet)
    {
        $projet->delete();
        return redirect()->route('admin.projets.index')->with('success', 'Projet supprimé.');
    }
}
