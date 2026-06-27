<?php

namespace App\Http\Controllers;

use App\Models\Organe;

class OrganeController extends Controller
{
    public function index()
    {
        $organes = Organe::orderBy('ordre')->get();

        return view('front.organes', compact('organes'));
    }
}
