<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotisation;
use App\Models\Depense;
use App\Models\DepenseCategory;
use App\Models\Donation;
use App\Models\Penalty;
use App\Models\Recette;
use App\Models\Sale;
use App\Models\RecetteCategory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RapportFinancierController extends Controller
{
    /**
     * Rapport financier : recettes (Dons = table donations, autres = table recettes) et dépenses par catégorie.
     */
    public function index(Request $request)
    {
        $from = $request->filled('from') ? $request->date('from') : now()->startOfYear();
        $to = $request->filled('to') ? $request->date('to') : now()->endOfYear();

        if ($from > $to) {
            $from = $to->copy()->startOfYear();
        }

        $this->ensureRecetteCategoriesForReport();
        $recetteCategories = RecetteCategory::orderBy('ordre')->get();
        $recettesByCategory = [];

        foreach ($recetteCategories as $cat) {
            if ($cat->code === RecetteCategory::CODE_DONS) {
                $montant = (float) Donation::whereBetween('date', [$from->toDateString(), $to->toDateString()])->sum('amount');
            } elseif ($cat->code === RecetteCategory::CODE_PENALITES) {
                $montant = (float) Penalty::whereBetween('date', [$from, $to])->sum('amount');
            } elseif (in_array($cat->code, RecetteCategory::codesVentes(), true)) {
                $montant = (float) Sale::whereBetween('date', [$from, $to])->sum('amount');
            } else {
                $montant = (float) Recette::where('recette_category_id', $cat->id)
                    ->whereBetween('date', [$from, $to])
                    ->sum('montant');
            }

            $recettesByCategory[$cat->id] = [
                'libelle' => $cat->libelle,
                'montant' => $montant,
            ];
        }

        $totalRecettes = array_sum(array_column($recettesByCategory, 'montant'));

        $depenseCategories = DepenseCategory::orderBy('ordre')->get();
        $depensesByCategory = [];
        foreach ($depenseCategories as $cat) {
            $sum = (float) Depense::where('depense_category_id', $cat->id)
                ->whereBetween('date', [$from, $to])
                ->sum('montant');
            $depensesByCategory[$cat->id] = [
                'libelle' => $cat->libelle,
                'montant' => $sum,
            ];
        }
        $totalDepenses = array_sum(array_column($depensesByCategory, 'montant'));

        $cotisationsParFamille = $this->getCotisationsParFamille($from, $to);
        $totalCotisations = array_sum(array_column($cotisationsParFamille, 'montant'));
        $solde = ($totalCotisations + $totalRecettes) - $totalDepenses;

        return view('admin.rapport-financier.index', [
            'from' => $from,
            'to' => $to,
            'cotisationsParFamille' => $cotisationsParFamille,
            'totalCotisations' => $totalCotisations,
            'recettesByCategory' => $recettesByCategory,
            'totalRecettes' => $totalRecettes,
            'depensesByCategory' => $depensesByCategory,
            'totalDepenses' => $totalDepenses,
            'solde' => $solde,
        ]);
    }

    /**
     * Garantit que les catégories de recettes (dont "Dons") existent en base,
     * pour que le rapport financier affiche toujours les dons depuis la table donations.
     */
    private function ensureRecetteCategoriesForReport(): void
    {
        $defaults = [
            ['code' => RecetteCategory::CODE_DONS, 'libelle' => 'Dons', 'ordre' => 1],
            ['code' => 'autres_ressources', 'libelle' => 'Autres ressources', 'ordre' => 2],
            ['code' => RecetteCategory::CODE_PENALITES, 'libelle' => 'Pénalités', 'ordre' => 3],
            ['code' => RecetteCategory::CODE_VENTES, 'libelle' => 'Vente de tee-shirts', 'ordre' => 4],
        ];
        foreach ($defaults as $item) {
            RecetteCategory::firstOrCreate(
                ['code' => $item['code']],
                ['libelle' => $item['libelle'], 'ordre' => $item['ordre'], 'is_active' => true]
            );
        }
    }

    /**
     * Cotisations validées de la période, regroupées par famille (date_paiement entre from et to).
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
     * Télécharger le rapport financier de la période en CSV (Excel).
     */
    public function download(Request $request): StreamedResponse
    {
        $data = $this->getReportDataForExport($request);
        $filename = 'rapport-financier-' . $data['from']->format('Y-m-d') . '-' . $data['to']->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $from = $data['from'];
            $to = $data['to'];
            $recettesByCategory = $data['recettesByCategory'];
            $totalRecettes = $data['totalRecettes'];
            $depensesByCategory = $data['depensesByCategory'];
            $totalDepenses = $data['totalDepenses'];
            $solde = $data['solde'];
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8 pour Excel
            fputcsv($out, ['Rapport financier MUDEP'], ';');
            fputcsv($out, ['Période du ' . $from->format('d/m/Y') . ' au ' . $to->format('d/m/Y')], ';');
            fputcsv($out, [], ';');

            $cotisationsParFamille = $data['cotisationsParFamille'];
            $totalCotisations = $data['totalCotisations'];
            fputcsv($out, ['Cotisations (par famille)'], ';');
            fputcsv($out, ['Famille', 'Montant (FCFA)'], ';');
            foreach ($cotisationsParFamille as $row) {
                fputcsv($out, [$row['libelle'], number_format($row['montant'], 0, ',', ' ')], ';');
            }
            fputcsv($out, ['Total cotisations', number_format($totalCotisations, 0, ',', ' ')], ';');
            fputcsv($out, [], ';');

            fputcsv($out, ['Recettes (hors cotisations)'], ';');
            fputcsv($out, ['Catégorie', 'Montant (FCFA)'], ';');
            foreach ($recettesByCategory as $row) {
                fputcsv($out, [$row['libelle'], number_format($row['montant'], 0, ',', ' ')], ';');
            }
            fputcsv($out, ['Total recettes', number_format($totalRecettes, 0, ',', ' ')], ';');
            fputcsv($out, [], ';');

            fputcsv($out, ['Dépenses'], ';');
            fputcsv($out, ['Catégorie', 'Montant (FCFA)'], ';');
            foreach ($depensesByCategory as $row) {
                fputcsv($out, [$row['libelle'], number_format($row['montant'], 0, ',', ' ')], ';');
            }
            fputcsv($out, ['Total dépenses', number_format($totalDepenses, 0, ',', ' ')], ';');
            fputcsv($out, [], ';');
            fputcsv($out, ['Solde (cotisations + recettes - dépenses)', number_format($solde, 0, ',', ' ') . ' FCFA'], ';');

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Télécharger le rapport financier de la période en PDF.
     */
    public function downloadPdf(Request $request)
    {
        $data = $this->getReportDataForExport($request);
        $filename = 'rapport-financier-' . $data['from']->format('Y-m-d') . '-' . $data['to']->format('Y-m-d') . '.pdf';
        $pdf = Pdf::loadView('admin.rapport-financier.pdf', $data);
        return $pdf->download($filename);
    }

    /**
     * Télécharger le rapport financier de la période en DOC (Word).
     */
    public function downloadDoc(Request $request)
    {
        $data = $this->getReportDataForExport($request);
        $html = view('admin.rapport-financier.doc', $data)->render();
        $filename = 'rapport-financier-' . $data['from']->format('Y-m-d') . '-' . $data['to']->format('Y-m-d') . '.doc';
        return response($html, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Données du rapport pour export (CSV/PDF/DOC) : from, to, listes recettes/dépenses, totaux.
     */
    private function getReportDataForExport(Request $request): array
    {
        $from = $request->filled('from') ? $request->date('from') : now()->startOfYear();
        $to = $request->filled('to') ? $request->date('to') : now()->endOfYear();
        if ($from > $to) {
            $from = $to->copy()->startOfYear();
        }

        $this->ensureRecetteCategoriesForReport();
        $recetteCategories = RecetteCategory::orderBy('ordre')->get();
        $recettesByCategory = [];
        foreach ($recetteCategories as $cat) {
            if ($cat->code === RecetteCategory::CODE_DONS) {
                $montant = (float) Donation::whereBetween('date', [$from->toDateString(), $to->toDateString()])->sum('amount');
            } elseif ($cat->code === RecetteCategory::CODE_PENALITES) {
                $montant = (float) Penalty::whereBetween('date', [$from, $to])->sum('amount');
            } elseif (in_array($cat->code, RecetteCategory::codesVentes(), true)) {
                $montant = (float) Sale::whereBetween('date', [$from, $to])->sum('amount');
            } else {
                $montant = (float) Recette::where('recette_category_id', $cat->id)
                    ->whereBetween('date', [$from, $to])
                    ->sum('montant');
            }

            $recettesByCategory[] = [
                'libelle' => $cat->libelle,
                'montant' => $montant,
            ];
        }
        $totalRecettes = array_sum(array_column($recettesByCategory, 'montant'));

        $depenseCategories = DepenseCategory::orderBy('ordre')->get();
        $depensesByCategory = [];
        foreach ($depenseCategories as $cat) {
            $depensesByCategory[] = [
                'libelle' => $cat->libelle,
                'montant' => (float) Depense::where('depense_category_id', $cat->id)
                    ->whereBetween('date', [$from, $to])
                    ->sum('montant'),
            ];
        }
        $totalDepenses = array_sum(array_column($depensesByCategory, 'montant'));
        $cotisationsParFamille = $this->getCotisationsParFamille($from, $to);
        $totalCotisations = array_sum(array_column($cotisationsParFamille, 'montant'));
        $solde = ($totalCotisations + $totalRecettes) - $totalDepenses;

        return [
            'from' => $from,
            'to' => $to,
            'cotisationsParFamille' => $cotisationsParFamille,
            'totalCotisations' => $totalCotisations,
            'recettesByCategory' => $recettesByCategory,
            'totalRecettes' => $totalRecettes,
            'depensesByCategory' => $depensesByCategory,
            'totalDepenses' => $totalDepenses,
            'solde' => $solde,
        ];
    }
}
