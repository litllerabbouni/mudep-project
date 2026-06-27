<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ActualiteController extends Controller
{
    public function index(Request $request)
    {
        $query = Actualite::with('auteur');
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        $actualites = $query->latest()->paginate(15)->withQueryString();
        return view('admin.actualites.index', compact('actualites'));
    }

    public function create()
    {
        return view('admin.actualites.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'type' => 'required|in:actualite,communique',
            'date_publication' => 'required|date',
            'est_publie' => 'boolean',
            'image' => 'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
        ]);

        $data = $validated;
        unset($data['image'], $data['gallery']);

        $data['slug'] = Str::slug($data['titre']) . '-' . uniqid();
        $data['auteur_id'] = auth()->id();
        $data['est_publie'] = $request->boolean('est_publie');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('actualites', 'public');
        }

        $actualite = Actualite::create($data);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $file) {
                $path = $file->store('actualites/gallery', 'public');
                $actualite->medias()->create([
                    'titre' => null,
                    'type' => 'photo',
                    'chemin' => $path,
                    'legende' => null,
                    'ordre' => $index,
                ]);
            }
        }

        return redirect()->route('admin.actualites.index')->with('success', 'Actualité créée.');
    }

    public function show(Actualite $actualite)
    {
        $actualite->load('auteur');
        return view('admin.actualites.show', compact('actualite'));
    }

    public function edit(Actualite $actualite)
    {
        return view('admin.actualites.edit', compact('actualite'));
    }

    public function update(Request $request, Actualite $actualite)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'type' => 'required|in:actualite,communique',
            'date_publication' => 'required|date',
            'est_publie' => 'boolean',
            'image' => 'nullable|image|max:2048',
            'gallery.*' => 'nullable|image|max:2048',
        ]);

        $data = $validated;
        unset($data['image'], $data['gallery']);

        $data['est_publie'] = $request->boolean('est_publie');

        if ($request->hasFile('image')) {
            if ($actualite->image && Storage::disk('public')->exists($actualite->image)) {
                Storage::disk('public')->delete($actualite->image);
            }
            $data['image'] = $request->file('image')->store('actualites', 'public');
        }

        $actualite->update($data);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $file) {
                $path = $file->store('actualites/gallery', 'public');
                $actualite->medias()->create([
                    'titre' => null,
                    'type' => 'photo',
                    'chemin' => $path,
                    'legende' => null,
                    'ordre' => $index,
                ]);
            }
        }

        return redirect()->route('admin.actualites.index')->with('success', 'Actualité mise à jour.');
    }

    public function destroy(Actualite $actualite)
    {
        $actualite->delete();
        return redirect()->route('admin.actualites.index')->with('success', 'Actualité supprimée.');
    }
}
