<?php

namespace App\Http\Controllers;

use App\Models\Projet;

class ProjetController extends Controller
{
    public function index()
    {
        $projets = Projet::orderBy('ordre')->get();

        return view('front.projets.index', compact('projets'));
    }

    public function show(string $slug)
    {
        $projet = Projet::where('slug', $slug)->firstOrFail();

        return view('front.projets.show', compact('projet'));
    }
}
