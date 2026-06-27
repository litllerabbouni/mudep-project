<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CotisationStatut;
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
        $data = $this->buildReportData($request);
        return view('admin.rapport-financier.index', $data);
    }

    /**
     * Télécharger le rapport financier de la période en CSV (Excel).
     */
    public function download(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);
        $filename = 'rapport-financier-' . $data['from']->format('Y-m-d') . '-' . $data['to']->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8 pour Excel
            fputcsv($out, ['Rapport financier MUDEP'], ';');
            fputcsv($out, ['Période du ' . $data['from']->format('d/m/Y') . ' au ' . $data['to']->format('d/m/Y')], ';');
            fputcsv($out, [], ';');

            fputcsv($out, ['Cotisations (par famille)'], ';');
            fputcsv($out, ['Famille', 'Montant (FCFA)'], ';');
            foreach ($data['cotisationsParFamille'] as $row) {
                fputcsv($out, [$row['libelle'], number_format($row['montant'], 0, ',', ' ')], ';');
            }
            fputcsv($out, ['Total cotisations', number_format($data['totalCotisations'], 0, ',', ' ')], ';');
            fputcsv($out, [], ';');

            fputcsv($out, ['Recettes (hors cotisations)'], ';');
            fputcsv($out, ['Catégorie', 'Montant (FCFA)'], ';');
            foreach ($data['recettesByCategory'] as $row) {
                fputcsv($out, [$row['libelle'], number_format($row['montant'], 0, ',', ' ')], ';');
            }
            fputcsv($out, ['Total recettes', number_format($data['totalRecettes'], 0, ',', ' ')], ';');
            fputcsv($out, [], ';');

            fputcsv($out, ['Dépenses'], ';');
            fputcsv($out, ['Catégorie', 'Montant (FCFA)'], ';');
            foreach ($data['depensesByCategory'] as $row) {
                fputcsv($out, [$row['libelle'], number_format($row['montant'], 0, ',', ' ')], ';');
            }
            fputcsv($out, ['Total dépenses', number_format($data['totalDepenses'], 0, ',', ' ')], ';');
            fputcsv($out, [], ';');
            fputcsv($out, ['Solde (cotisations + recettes - dépenses)', number_format($data['solde'], 0, ',', ' ') . ' FCFA'], ';');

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
        $data = $this->buildReportData($request);
        $filename = 'rapport-financier-' . $data['from']->format('Y-m-d') . '-' . $data['to']->format('Y-m-d') . '.pdf';
        $pdf = Pdf::loadView('admin.rapport-financier.pdf', $data);
        return $pdf->download($filename);
    }

    /**
     * Télécharger le rapport financier de la période en DOC (Word).
     */
    public function downloadDoc(Request $request)
    {
        $data = $this->buildReportData($request);
        $html = view('admin.rapport-financier.doc', $data)->render();
        $filename = 'rapport-financier-' . $data['from']->format('Y-m-d') . '-' . $data['to']->format('Y-m-d') . '.doc';
        return response($html, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Construit le dataset complet du rapport financier.
     * Utilisé par index() (vue HTML) et les exports CSV/PDF/DOC.
     *
     * @return array{from: \Carbon\Carbon, to: \Carbon\Carbon, cotisationsParFamille: array, totalCotisations: float, recettesByCategory: array, totalRecettes: float, depensesByCategory: array, totalDepenses: float, solde: float}
     */
    private function buildReportData(Request $request): array
    {
        $from = $request->filled('from') ? $request->date('from') : now()->startOfYear();
        $to   = $request->filled('to')   ? $request->date('to')   : now()->endOfYear();

        if ($from > $to) {
            $from = $to->copy()->startOfYear();
        }

        $recettesByCategory = [];
        foreach (RecetteCategory::orderBy('ordre')->get() as $cat) {
            $montant = match (true) {
                $cat->code === RecetteCategory::CODE_DONS
                    => (float) Donation::whereBetween('date', [$from->toDateString(), $to->toDateString()])->sum('amount'),
                $cat->code === RecetteCategory::CODE_PENALITES
                    => (float) Penalty::whereBetween('date', [$from, $to])->sum('amount'),
                in_array($cat->code, RecetteCategory::codesVentes(), true)
                    => (float) Sale::whereBetween('date', [$from, $to])->sum('amount'),
                default
                    => (float) Recette::where('recette_category_id', $cat->id)
                        ->whereBetween('date', [$from, $to])
                        ->sum('montant'),
            };

            $recettesByCategory[$cat->id] = [
                'libelle' => $cat->libelle,
                'montant' => $montant,
            ];
        }

        $depensesByCategory = [];
        foreach (DepenseCategory::orderBy('ordre')->get() as $cat) {
            $depensesByCategory[$cat->id] = [
                'libelle' => $cat->libelle,
                'montant' => (float) Depense::where('depense_category_id', $cat->id)
                    ->whereBetween('date', [$from, $to])
                    ->sum('montant'),
            ];
        }

        $cotisationsParFamille = $this->getCotisationsParFamille($from, $to);
        $totalRecettes         = array_sum(array_column($recettesByCategory, 'montant'));
        $totalDepenses         = array_sum(array_column($depensesByCategory, 'montant'));
        $totalCotisations      = array_sum(array_column($cotisationsParFamille, 'montant'));

        return [
            'from'                  => $from,
            'to'                    => $to,
            'cotisationsParFamille' => $cotisationsParFamille,
            'totalCotisations'      => $totalCotisations,
            'recettesByCategory'    => $recettesByCategory,
            'totalRecettes'         => $totalRecettes,
            'depensesByCategory'    => $depensesByCategory,
            'totalDepenses'         => $totalDepenses,
            'solde'                 => ($totalCotisations + $totalRecettes) - $totalDepenses,
        ];
    }

    /**
     * Cotisations validées de la période, regroupées par famille (date_paiement entre from et to).
     *
     * @return array<int, array{libelle: string, montant: float}>
     */
    private function getCotisationsParFamille($from, $to): array
    {
        $rows = Cotisation::query()
            ->where('cotisations.statut', CotisationStatut::VALIDE->value)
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
}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                