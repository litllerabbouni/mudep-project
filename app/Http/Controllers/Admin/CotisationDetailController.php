<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CotisationDetail;
use Illuminate\Http\Request;

class CotisationDetailController extends Controller
{
    public function index(Request $request)
    {
        $query = CotisationDetail::with(['cotisation.member.category']);

        if ($request->filled('annee')) {
            $query->where('annee', (int) $request->annee);
        }

        if ($request->filled('statut')) {
            $query->whereHas('cotisation', function ($q) use ($request) {
                $q->where('statut', $request->statut);
            });
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('cotisation.member', function ($q) use ($s) {
                $q->where(function ($sub) use ($s) {
                    $like = "%{$s}%";
                    $sub->where('lastname', 'like', $like)
                        ->orWhere('firstname', 'like', $like)
                        ->orWhere('registration_number', 'like', $like)
                        // Recherche sur le nom complet "Prénom Nom" ou "Nom Prénom"
                        ->orWhereRaw('CONCAT(firstname, " ", lastname) LIKE ?', [$like])
                        ->orWhereRaw('CONCAT(lastname, " ", firstname) LIKE ?', [$like]);
                });
            });
        }

        $details = $query->orderBy('annee', 'desc')
            ->orderBy('cotisation_id', 'desc')
            ->paginate(25)
            ->withQueryString();

        return view('admin.cotisation-details.index', compact('details'));
    }
}

