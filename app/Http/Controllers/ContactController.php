<?php

namespace App\Http\Controllers;

use App\Helpers\AntiBot;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        if (AntiBot::isBot($request)) {
            return redirect()->route('contact')->withInput($request->except([AntiBot::HONEYPOT_FIELD, AntiBot::TIMESTAMP_FIELD]));
        }

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'sujet' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('contact')->with('success', 'Votre message a bien été envoyé. Nous vous répondrons dans les meilleurs délais.');
    }
}
