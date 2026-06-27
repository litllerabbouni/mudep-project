<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotisation;
use App\Models\CotisationDetail;
use App\Models\Member;
use Illuminate\Http\Request;

class CotisationController extends Controller
{
    public function index(Request $request)
    {
        $query = Cotisation::with(['member.category', 'enregistrePar', 'validePar']);
        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }
        if ($request->filled('annee')) {
            $query->where('annee', $request->annee);
        }
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        $cotisations = $query->latest()->paginate(15)->withQueryString();
        return view('admin.cotisations.index', compact('cotisations'));
    }

    public function create()
    {
        $members = Member::where('status', 'approved')->orderBy('lastname')->orderBy('firstname')->get();
        return view('admin.cotisations.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
        ]);
        $member = Member::with('category')->findOrFail($validated['member_id']);
        $validated['annee'] = $member->getProchaineAnneeCotisation();
        $validated['enregistre_par'] = auth()->id();
        $validated['statut'] = 'en_attente';

        $anneesPrevues = $this->anneesCouvertesPour($member, $validated['annee'], (float) $validated['montant']);
        $doublons = $this->anneesDejaPrisesPourMembre($validated['member_id'], null);
        $conflits = array_intersect($anneesPrevues, $doublons);
        if (! empty($conflits)) {
            sort($conflits);
            $prochaine = $member->getProchaineAnneeCotisation();
            return redirect()->back()->with('error', 'Unicité des années : les années ' . implode(', ', $conflits) . ' sont déjà présentes pour ce membre (quel que soit le statut). Prochaine année disponible : ' . $prochaine . '.');
        }

        try {
            $cotisation = Cotisation::create($validated);
            $cotisation->syncDetails();
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            return redirect()->back()->with('error', 'Un membre ne peut avoir qu\'une seule ligne par année. Une cotisation existe déjà pour une de ces années.');
        }

        return redirect()->route('admin.cotisations.index')->with('success', 'Cotisation enregistrée (années couvertes : à partir de ' . $validated['annee'] . ').');
    }

    public function show(Cotisation $cotisation)
    {
        $cotisation->load(['member.category', 'details', 'enregistrePar', 'validePar']);
        return view('admin.cotisations.show', compact('cotisation'));
    }

    public function edit(Cotisation $cotisation)
    {
        if ($cotisation->statut !== 'en_attente') {
            return redirect()->route('admin.cotisations.index')->with('error', 'Seules les cotisations en attente peuvent être modifiées.');
        }
        $members = Member::where('status', 'approved')->orderBy('lastname')->get();
        return view('admin.cotisations.edit', compact('cotisation', 'members'));
    }

    public function update(Request $request, Cotisation $cotisation)
    {
        if ($cotisation->statut !== 'en_attente') {
            return redirect()->back()->with('error', 'Cotisation déjà validée ou rejetée.');
        }
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'annee' => 'required|integer|min:2000|max:2100',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'statut' => 'nullable|in:en_attente,valide,rejete',
            'commentaire_rejet' => 'nullable|string|max:1000',
        ]);
        if (! empty($validated['statut']) && in_array($validated['statut'], [Cotisation::STATUT_VALIDE, Cotisation::STATUT_REJETE])) {
            // Règle FIFO : on ne peut traiter (valider / rejeter) qu'une cotisation
            // si toutes les cotisations en attente plus anciennes du même membre ont été traitées.
            if ($this->hasOlderPendingForMember($validated['member_id'], $cotisation->id)) {
                return redirect()->back()->with('error', 'Règle FIFO : cette cotisation n\'est pas la plus ancienne en attente pour ce membre. Veuillez d\'abord traiter les cotisations en attente plus anciennes.');
            }
            $validated['valide_par'] = auth()->id();
            if ($validated['statut'] === Cotisation::STATUT_VALIDE) {
                $validated['commentaire_rejet'] = null;
                // Vérifier qu'aucune année couverte n'est déjà validée pour ce membre (pas de doublon)
                $member = Member::with('category')->find($validated['member_id']);
                $annuelle = $member && $member->category && $member->category->annual_fee > 0
                    ? (float) $member->category->annual_fee
                    : 0.0;
                $nbAnnees = $annuelle > 0 ? (int) floor($validated['montant'] / $annuelle) : 0;
                $anneesCetteCotisation = $nbAnnees > 0
                    ? array_map(fn ($i) => $validated['annee'] + $i, range(0, $nbAnnees - 1))
                    : [];
                $anneesDejaValidees = CotisationDetail::whereHas('cotisation', function ($q) use ($validated, $cotisation) {
                    $q->where('member_id', $validated['member_id'])
                        ->where('statut', Cotisation::STATUT_VALIDE)
                        ->where('id', '!=', $cotisation->id);
                })->pluck('annee')->unique()->values()->toArray();
                $doublons = array_intersect($anneesCetteCotisation, $anneesDejaValidees);
                if (! empty($doublons)) {
                    sort($doublons);
                    return redirect()->back()->with('error', 'Validation refusée : les années ' . implode(', ', $doublons) . ' sont déjà couvertes pour ce membre. Un membre ne peut pas payer deux fois la même année.');
                }
            }
        } else {
            unset($validated['statut'], $validated['commentaire_rejet']);
        }

        $member = Member::with('category')->find($validated['member_id']);
        $anneesPrevues = $this->anneesCouvertesPour($member, $validated['annee'], (float) $validated['montant']);
        $anneesDejaPrises = $this->anneesDejaPrisesPourMembre($validated['member_id'], $cotisation->id);
        $conflits = array_intersect($anneesPrevues, $anneesDejaPrises);
        if (! empty($conflits)) {
            sort($conflits);
            $prochaine = $member->getProchaineAnneeCotisation();
            return redirect()->back()->with('error', 'Unicité des années : les années ' . implode(', ', $conflits) . ' sont déjà présentes pour ce membre. Prochaine année disponible : ' . $prochaine . '.');
        }

        try {
            $cotisation->update($validated);
            $cotisation->syncDetails();
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            return redirect()->back()->with('error', 'Un membre ne peut avoir qu\'une seule ligne par année. Une cotisation existe déjà pour une de ces années.');
        }

        return redirect()->route('admin.cotisations.index')->with('success', 'Cotisation mise à jour.');
    }

    public function destroy(Cotisation $cotisation)
    {
        if ($cotisation->statut !== 'en_attente') {
            return redirect()->back()->with('error', 'Seules les cotisations en attente peuvent être supprimées.');
        }
        // Règle LIFO : on ne peut supprimer qu'une cotisation en attente
        // si toutes les cotisations en attente plus récentes du même membre ont été supprimées.
        if ($this->hasNewerPendingForMember($cotisation->member_id, $cotisation->id)) {
            return redirect()->back()->with('error', 'Règle LIFO : cette cotisation n\'est pas la plus récente en attente pour ce membre. Veuillez d\'abord supprimer les cotisations en attente plus récentes.');
        }
        $cotisation->delete();
        return redirect()->route('admin.cotisations.index')->with('success', 'Cotisation supprimée.');
    }

    /**
     * Valider une cotisation (statut en_attente → valide).
     * Refuse si une année couverte est déjà validée pour ce membre (pas de doublon).
     */
    public function valider(Cotisation $cotisation)
    {
        if ($cotisation->statut !== Cotisation::STATUT_EN_ATTENTE) {
            return redirect()->back()->with('error', 'Seules les cotisations en attente peuvent être validées.');
        }

        // Règle FIFO : on ne peut valider qu'une cotisation en attente
        // si toutes les cotisations en attente plus anciennes du même membre ont été traitées.
        if ($this->hasOlderPendingForMember($cotisation->member_id, $cotisation->id)) {
            return redirect()->back()->with('error', 'Règle FIFO : cette cotisation n\'est pas la plus ancienne en attente pour ce membre. Veuillez d\'abord traiter les cotisations en attente plus anciennes.');
        }

        $anneesCetteCotisation = $cotisation->getAnneesCouvertes();
        $anneesDejaValidees = CotisationDetail::whereHas('cotisation', function ($q) use ($cotisation) {
            $q->where('member_id', $cotisation->member_id)
                ->where('statut', Cotisation::STATUT_VALIDE)
                ->where('id', '!=', $cotisation->id);
        })->pluck('annee')->unique()->values()->toArray();

        $doublons = array_intersect($anneesCetteCotisation, $anneesDejaValidees);
        if (! empty($doublons)) {
            sort($doublons);
            return redirect()->back()->with('error', 'Validation refusée : les années ' . implode(', ', $doublons) . ' sont déjà couvertes pour ce membre. Un membre ne peut pas payer deux fois la même année.');
        }

        $cotisation->update([
            'statut' => Cotisation::STATUT_VALIDE,
            'valide_par' => auth()->id(),
            'commentaire_rejet' => null,
        ]);
        return redirect()->back()->with('success', 'Cotisation validée.');
    }

    /**
     * Rejeter une cotisation (statut en_attente → rejete).
     */
    public function rejeter(Request $request, Cotisation $cotisation)
    {
        if ($cotisation->statut !== Cotisation::STATUT_EN_ATTENTE) {
            return redirect()->back()->with('error', 'Seules les cotisations en attente peuvent être rejetées.');
        }
        $validated = $request->validate([
            'commentaire_rejet' => 'nullable|string|max:1000',
        ]);
        $cotisation->update([
            'statut' => Cotisation::STATUT_REJETE,
            'valide_par' => auth()->id(),
            'commentaire_rejet' => $validated['commentaire_rejet'] ?? null,
        ]);
        return redirect()->back()->with('success', 'Cotisation rejetée.');
    }

    /**
     * Années couvertes par un montant pour un membre (selon cotisation annuelle de sa catégorie).
     *
     * @return int[]
     */
    private function anneesCouvertesPour(Member $member, int $annee, float $montant): array
    {
        $annuelle = $member && $member->category && $member->category->annual_fee > 0
            ? (float) $member->category->annual_fee
            : 0.0;
        $nb = $annuelle > 0 ? (int) floor($montant / $annuelle) : 0;
        if ($nb <= 0) {
            return [];
        }
        return array_map(fn ($i) => $annee + $i, range(0, $nb - 1));
    }

    /**
     * Années déjà présentes dans cotisation_details pour un membre (quel que soit le statut).
     * Si $excludeCotisationId est fourni, on exclut les détails de cette cotisation (pour une mise à jour).
     *
     * @return int[]
     */
    private function anneesDejaPrisesPourMembre(int $memberId, ?int $excludeCotisationId): array
    {
        $query = CotisationDetail::where('member_id', $memberId);
        if ($excludeCotisationId !== null) {
            $query->where('cotisation_id', '!=', $excludeCotisationId);
        }
        return $query->pluck('annee')->unique()->values()->toArray();
    }

    /**
     * Indique si le membre a au moins une cotisation en attente plus ancienne que celle-ci.
     * Règle FIFO (validation/rejet) : tri par id croissant (équivalent à created_at ASC).
     */
    private function hasOlderPendingForMember(int $memberId, int $currentCotisationId): bool
    {
        return Cotisation::where('member_id', $memberId)
            ->where('statut', Cotisation::STATUT_EN_ATTENTE)
            ->where('id', '<', $currentCotisationId)
            ->exists();
    }

    /**
     * Indique si le membre a au moins une cotisation en attente plus récente que celle-ci.
     * Règle LIFO (suppression) : tri par id décroissant (équivalent à created_at DESC).
     */
    private function hasNewerPendingForMember(int $memberId, int $currentCotisationId): bool
    {
        return Cotisation::where('member_id', $memberId)
            ->where('statut', Cotisation::STATUT_EN_ATTENTE)
            ->where('id', '>', $currentCotisationId)
            ->exists();
    }
}
