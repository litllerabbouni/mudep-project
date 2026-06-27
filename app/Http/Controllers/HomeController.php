<?php

namespace App\Http\Controllers;

use App\Models\Actualite;
use App\Models\HeroSlide;
use App\Models\MutuelleInfo;
use App\Models\Projet;

class HomeController extends Controller
{
    public function index()
    {
        $heroSlides = HeroSlide::active()->ordered()->limit(3)->get();
        $actualites = Actualite::where('est_publie', true)->orderBy('date_publication', 'desc')->limit(3)->get();
        $projetsRecents = Projet::orderBy('ordre')->orderBy('created_at', 'desc')->limit(3)->get();

        return view('front.home', compact('heroSlides', 'actualites', 'projetsRecents'));
    }
}
