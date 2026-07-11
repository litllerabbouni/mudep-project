<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\MemberStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsMember
{
    /**
     * Vérifie que l'utilisateur connecté est bien associé à un membre (adhérent) approuvé.
     * Sinon, redirection vers la page d'accueil avec un message.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! $user->member_id) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Accès réservé aux adhérents. Votre compte n\'est pas associé à une fiche membre.'], 403);
            }
            return redirect()->route('home')->with('error', 'L\'espace membre est réservé aux adhérents. Votre compte n\'est pas encore associé à une fiche membre. Contactez l\'administration.');
        }

        $member = $user->member;
        if (! $member) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Fiche membre introuvable.'], 403);
            }
            return redirect()->route('home')->with('error', 'Fiche membre introuvable. Contactez l\'administration.');
        }

        if ($member->status !== MemberStatus::APPROVED->value) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Votre adhésion n\'est pas encore validée.'], 403);
            }
            return redirect()->route('home')->with('error', 'Votre adhésion n\'est pas encore validée. Vous pourrez accéder à l\'espace membre une fois votre dossier approuvé.');
        }

        return $next($request);
    }
}
