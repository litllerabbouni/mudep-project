<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MutuelleInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MutuelleInfoController extends Controller
{
    public function edit()
    {
        $info = MutuelleInfo::getInstance();
        if (! $info) {
            $info = new MutuelleInfo([
                'name' => 'Mutuelle pour le Développement de Pliké-Totokro',
                'sigle' => 'MUDEP',
            ]);
        }
        $logoUrl = $info->logo && Storage::disk('public')->exists($info->logo)
            ? route('storage.file', ['path' => $info->logo])
            : null;
        $faviconUrl = $info->favicon && Storage::disk('public')->exists($info->favicon)
            ? route('storage.file', ['path' => $info->favicon])
            : null;

        return view('admin.mutuelle-infos.edit', compact('info', 'logoUrl', 'faviconUrl'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sigle' => 'required|string|max:50',
            'logo' => 'nullable|string|max:255',
            'favicon' => 'nullable|string|max:255',
            'logo_file' => 'nullable|image|max:2048',
            'favicon_file' => 'nullable|image|max:512',
            'historique' => 'nullable|string',
            'missions' => 'nullable|string',
            'vision' => 'nullable|string',
            'valeurs' => 'nullable|string',
            'objectifs' => 'nullable|string',
            'adresse' => 'nullable|string',
            'telephone' => 'nullable|string|max:50',
            'telephone_secondaire' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'boite_postale' => 'nullable|string|max:50',
            'site_web' => 'nullable|string|max:255',
            'pays' => 'nullable|string|max:100',
            'ville' => 'nullable|string|max:100',
            'date_creation' => 'nullable|date',
            'numero_agrement' => 'nullable|string|max:100',
            'nombre_membres_approx' => 'nullable|integer|min:0',
        ]);

        unset($validated['logo_file'], $validated['favicon_file']);

        $info = MutuelleInfo::getInstance();
        if (! $info) {
            $info = new MutuelleInfo();
        }
        $info->fill($validated);

        if ($request->hasFile('logo_file')) {
            if ($info->logo && Storage::disk('public')->exists($info->logo)) {
                Storage::disk('public')->delete($info->logo);
            }
            $ext = $request->file('logo_file')->getClientOriginalExtension() ?: 'png';
            $info->logo = $request->file('logo_file')->storeAs('mutuelle', 'logo.' . $ext, 'public');
        }

        if ($request->hasFile('favicon_file')) {
            if ($info->favicon && Storage::disk('public')->exists($info->favicon)) {
                Storage::disk('public')->delete($info->favicon);
            }
            $ext = $request->file('favicon_file')->getClientOriginalExtension() ?: 'ico';
            $info->favicon = $request->file('favicon_file')->storeAs('mutuelle', 'favicon.' . $ext, 'public');
        }

        $info->save();

        return redirect()->route('admin.mutuelle-infos.edit')->with('success', 'Informations mutuelle mises à jour.');
    }
}
