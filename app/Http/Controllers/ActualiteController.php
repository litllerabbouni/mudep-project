<?php

namespace App\Http\Controllers;

use App\Models\Actualite;

class ActualiteController extends Controller
{
    public function index()
    {
        $actualites = Actualite::where('est_publie', true)->orderByDesc('date_publication')->paginate(9);

        return view('front.actualites.index', compact('actualites'));
    }

    public function show(string $slug)
    {
        $actualite = Actualite::where('slug', $slug)->where('est_publie', true)->firstOrFail();

        return view('front.actualites.show', compact('actualite'));
    }
}
