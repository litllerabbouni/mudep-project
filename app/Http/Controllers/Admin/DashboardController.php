<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotisation;
use App\Models\Depense;
use App\Models\Donation;
use App\Models\Member;
use App\Models\Penalty;
use App\Models\Recette;
use App\Models\Sale;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'members' => Member::count(),
            'members_pending' => Member::where('status', 'pending')->count(),
            'cotisations_attente' => Cotisation::where('statut', 'en_attente')->count(),
            'donations_total' => Donation::sum('amount'),
        ];

        $anneeEnCours = (int) date('Y');
        $debutAnnee = Carbon::createFromDate($anneeEnCours, 1, 1)->startOfDay();
        $finAnnee = Carbon::createFromDate($anneeEnCours, 12, 31)->endOfDay();

        $cotisationsParFamilleAnneeEnCours = $this->getCotisationsParFamille($debutAnnee, $finAnnee);
        $cotisationsParFamilleCumul = $this->getCotisationsParFamilleToutesAnnees();

        $adhesionsByYear = Member::query()
            ->selectRaw('YEAR(created_at) as year')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total', 'year')
            ->all();

        $cotisationsByYear = Cotisation::query()
            ->where('statut', Cotisation::STATUT_VALIDE)
            ->selectRaw('YEAR(date_paiement) as year')
            ->selectRaw('SUM(montant) as total')
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total', 'year')
            ->all();

        $recettesByYear = $this->getRecettesByYear();
        $depensesByYear = Depense::query()
            ->selectRaw('YEAR(date) as year')
            ->selectRaw('SUM(montant) as total')
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total', 'year')
            ->all();

        $years = $this->yearRange($adhesionsByYear, array_merge($cotisationsByYear, $recettesByYear, $depensesByYear));
        $chartAdhesions = [
            'labels' => $years,
            'data' => array_map(fn ($y) => (int) ($adhesionsByYear[$y] ?? 0), $years),
        ];
        $chartCotisations = [
            'labels' => $years,
            'data' => array_map(fn ($y) => (float) ($cotisationsByYear[$y] ?? 0), $years),
        ];
        $chartRecettes = [
            'labels' => $years,
            'data' => array_map(fn ($y) => (float) ($recettesByYear[$y] ?? 0), $years),
        ];
        $chartDepenses = [
            'labels' => $years,
            'data' => array_map(fn ($y) => (float) ($depensesByYear[$y] ?? 0), $years),
        ];

        return view('admin.dashboard', compact(
            'stats',
            'chartAdhesions',
            'chartCotisations',
            'chartRecettes',
            'chartDepenses',
            'cotisationsParFamilleAnneeEnCours',
            'cotisationsParFamilleCumul',
            'anneeEnCours'
        ));
    }

    /**
     * Cotisations validées de la période, regroupées par famille.
     *
     * @return array<int, array{libelle: string, montant: float}>
     */
    private function getCotisationsParFamille($from, $to): array
    {
        $rows = Cotisation::query()
            ->where('cotisations.statut', Cotisation::STATUT_VALIDE)
            ->whereBetween('cotisations.date_paiement', [$from, $to])
            ->join('members', 'cotisations.member_id', '=', 'members.id')
            ->leftJoin('familles', 'members.famille_id', '=', 'familles.id')
            ->selectRaw('COALESCE(familles.nom, "Sans famille") as famille_nom, SUM(cotisations.montant) as montant')
            ->groupByRaw('COALESCE(familles.nom, "Sans famille")')
            ->orderByRaw('COALESCE(familles.nom, "Sans famille")')
            ->get();

        return $rows->map(fn ($r) => [
            'libelle' => $r->famille_nom,
            'montant' => (float) $r->montant,
        ])->values()->all();
    }

    /**
     * Cotisations validées, cumul toutes années, regroupées par famille.
     *
     * @return array<int, array{libelle: string, montant: float}>
     */
    private function getCotisationsParFamilleToutesAnnees(): array
    {
        $rows = Cotisation::query()
            ->where('cotisations.statut', Cotisation::STATUT_VALIDE)
            ->join('members', 'cotisations.member_id', '=', 'members.id')
            ->leftJoin('familles', 'members.famille_id', '=', 'familles.id')
            ->selectRaw('COALESCE(familles.nom, "Sans famille") as famille_nom, SUM(cotisations.montant) as montant')
            ->groupByRaw('COALESCE(familles.nom, "Sans famille")')
            ->orderByRaw('COALESCE(familles.nom, "Sans famille")')
            ->get();

        return $rows->map(fn ($r) => [
            'libelle' => $r->famille_nom,
            'montant' => (float) $r->montant,
        ])->values()->all();
    }

    /**
     * Recettes (dons + pénalités + ventes + recettes) par année.
     *
     * @return array<int, float>
     */
    private function getRecettesByYear(): array
    {
        $donations = Donation::query()
            ->selectRaw('YEAR(date) as year')
            ->selectRaw('SUM(amount) as total')
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total', 'year')
            ->all();

        $penalties = Penalty::query()
            ->selectRaw('YEAR(date) as year')
            ->selectRaw('SUM(amount) as total')
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total', 'year')
            ->all();

        $sales = Sale::query()
            ->selectRaw('YEAR(date) as year')
            ->selectRaw('SUM(amount) as total')
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total', 'year')
            ->all();

        $recettes = Recette::query()
            ->selectRaw('YEAR(date) as year')
            ->selectRaw('SUM(montant) as total')
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total', 'year')
            ->all();

        $allYears = array_unique(array_merge(
            array_keys($donations),
            array_keys($penalties),
            array_keys($sales),
            array_keys($recettes)
        ));
        $result = [];
        foreach ($allYears as $year) {
            $result[$year] = (float) ($donations[$year] ?? 0)
                + (float) ($penalties[$year] ?? 0)
                + (float) ($sales[$year] ?? 0)
                + (float) ($recettes[$year] ?? 0);
        }
        ksort($result, SORT_NUMERIC);
        return $result;
    }

    /**
     * Retourne la liste des années (ordre croissant) couvrant les séries.
     * Au moins l'année en cours si aucune donnée.
     */
    private function yearRange(array $adhesionsByYear, array $otherSeries): array
    {
        $allYears = array_unique(array_merge(
            array_keys($adhesionsByYear),
            array_keys($otherSeries),
            [(int) date('Y')]
        ));
        sort($allYears, SORT_NUMERIC);
        return array_values($allYears);
    }
}
