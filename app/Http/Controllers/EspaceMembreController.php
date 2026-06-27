<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EspaceMembreController extends Controller
{
    /**
     * Tableau de bord de l'espace membre (accueil).
     */
    public function index()
    {
        $member = auth()->user()->member;
        $member->load(['category', 'famille']);

        $cotisations = Cotisation::where('member_id', $member->id)
            ->orderBy('annee', 'desc')
            ->limit(5)
            ->get();

        $totalCotisationsValidees = Cotisation::where('member_id', $member->id)
            ->where('statut', Cotisation::STATUT_VALIDE)
            ->sum('montant');

        return view('espace-membre.dashboard', [
            'member' => $member,
            'cotisations' => $cotisations,
            'totalCotisationsValidees' => $totalCotisationsValidees,
        ]);
    }

    /**
     * Liste des cotisations du membre connecté.
     */
    public function cotisations()
    {
        $member = auth()->user()->member;
        $cotisations = Cotisation::where('member_id', $member->id)
            ->orderBy('date_paiement', 'desc')
            ->orderBy('annee', 'desc')
            ->paginate(15);

        return view('espace-membre.cotisations', [
            'member' => $member,
            'cotisations' => $cotisations,
        ]);
    }

    /**
     * Afficher les informations du membre (profil).
     */
    public function profil()
    {
        $member = auth()->user()->member;
        $member->load(['category', 'famille', 'ville']);

        return view('espace-membre.profil', ['member' => $member]);
    }

    /**
     * Mettre à jour les informations du membre (champs autorisés).
     */
    public function updateProfil(Request $request)
    {
        $member = auth()->user()->member;

        $validated = $request->validate([
            'phone' => 'nullable|string|max:30',
            'phone_secondary' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'neighborhood' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_box' => 'nullable|string|max:50',
            'profession' => 'nullable|string|max:150',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($member->photo && Storage::disk('public')->exists($member->photo)) {
                Storage::disk('public')->delete($member->photo);
            }
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        }

        $member->update($validated);

        return redirect()->route('espace-membre.profil')->with('success', 'Vos informations ont été mises à jour.');
    }
}
