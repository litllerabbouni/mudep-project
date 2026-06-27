<?php

namespace App\Http\Controllers;

use App\Helpers\AntiBot;
use App\Models\Famille;
use App\Models\Member;
use App\Models\MemberCategory;
use App\Models\Ville;
use Illuminate\Http\Request;

class AdhesionController extends Controller
{
    public function create()
    {
        $categories = MemberCategory::orderBy('id')->get();
        $villes = Ville::with('region')->orderBy('name')->get();
        $familles = Famille::orderBy('nom')->get();

        return view('front.adhesion.create', compact('categories', 'villes', 'familles'));
    }

    public function store(Request $request)
    {
        if (AntiBot::isBot($request)) {
            return redirect()->route('adhesion.create')->withInput($request->except([AntiBot::HONEYPOT_FIELD, AntiBot::TIMESTAMP_FIELD]));
        }

        $validated = $request->validate([
            'lastname' => 'required|string|max:255',
            'firstname' => 'required|string|max:255',
            'gender' => 'nullable|in:M,F',
            'birth_date' => 'nullable|date',
            'birth_place' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'national_id_type' => 'nullable|string|max:80|in:attestation_identite,cni,passeport,permis_conduire',
            'national_id_number' => 'nullable|string|max:255|unique:members,national_id_number',
            'marital_status' => 'nullable|string|max:50',
            'profession' => 'nullable|string|max:255',
            'phone' => 'required|string|max:50',
            'phone_secondary' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'postal_box' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'residence' => 'nullable|string|max:255',
            'neighborhood' => 'nullable|string|max:255',
            'grandfather_full_name' => 'nullable|string|max:255',
            'ville_id' => 'required|exists:villes,id',
            'famille_id' => 'required|exists:familles,id',
            'category_id' => 'required|exists:member_categories,id',
            'contribution_start_year' => 'nullable|integer|min:2000|max:2100',
            'photo' => 'nullable|image|max:2048',
        ]);

        $validated['registration_number'] = 'MUDEP-' . date('Y') . '-' . str_pad((string) (Member::max('id') + 1), 5, '0', STR_PAD_LEFT);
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
