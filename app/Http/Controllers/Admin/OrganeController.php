<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrganeController extends Controller
{
    public function index()
    {
        $organes = Organe::orderBy('ordre')->orderBy('nom')->paginate(15);
        return view('admin.organes.index', compact('organes'));
    }

    public function create()
    {
        return view('admin.organes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ordre' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $validated;
        unset($data['image']);

        $data['slug'] = Str::slug($data['nom']) . '-' . uniqid();
        $data['ordre'] = $data['ordre'] ?? 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('organes', 'public');
        }

        Organe::create($data);

        return redirect()->route('admin.organes.index')->with('success', 'Organe créé.');
    }

    public function show(Organe $organe)
    {
        return view('admin.organes.show', compact('organe'));
    }

    public function edit(Organe $organe)
    {
        return view('admin.organes.edit', compact('organe'));
    }

    public function update(Request $request, Organe $organe)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ordre' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $validated;
        unset($data['image']);

        if ($request->hasFile('image')) {
            if ($organe->image && Storage::disk('public')->exists($organe->image)) {
                Storage::disk('public')->delete($organe->image);
            }
            $data['image'] = $request->file('image')->store('organes', 'public');
        }

        $organe->update($data);

        return redirect()->route('admin.organes.index')->with('success', 'Organe mis à jour.');
    }

    public function destroy(Organe $organe)
    {
        $organe->delete();
        return redirect()->route('admin.organes.index')->with('success', 'Organe supprimé.');
    }
}
