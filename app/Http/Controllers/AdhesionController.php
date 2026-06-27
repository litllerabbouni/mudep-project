<?php

namespace App\Http\Controllers;

use App\Helpers\AntiBot;
use App\Http\Requests\StoreMemberRequest;
use App\Models\Famille;
use App\Models\Member;
use App\Models\MemberCategory;
use App\Models\Ville;

class AdhesionController extends Controller
{
    public function create()
    {
        $categories = MemberCategory::orderBy('id')->get();
        $villes = Ville::with('region')->orderBy('name')->get();
        $familles = Famille::orderBy('nom')->get();

        return view('front.adhesion.create', compact('categories', 'villes', 'familles'));
    }

    public function store(StoreMemberRequest $request)
    {
        if (AntiBot::isBot($request)) {
            return redirect()->route('adhesion.create')->withInput($request->except([AntiBot::HONEYPOT_FIELD, AntiBot::TIMESTAMP_FIELD]));
        }

        $validated = $request->validated();

        $validated['status'] = Member::STATUS_PENDING;

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        } else {
            $validated['photo'] = null;
        }

        Member::create($validated);

        return redirect()->route('adhesion.create')->with('success', 'Votre demande d\'adhésion a bien été enregistrée. Vous recevrez un numéro d\'immatriculation après validation par l\'administration. Nous vous recontacterons.');
    }
}
