<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Enums\MemberStatus;
use App\Helpers\AntiBot;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        if (AntiBot::isBot($request)) {
            return redirect()->back()->withErrors(['email' => trans('auth.failed')])->withInput($request->only('email', 'remember'));
        }

        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();
        $defaultUrl = RouteServiceProvider::HOME;
        if (
            $user->member_id
            && $user->member
            && $user->member->status === MemberStatus::APPROVED->value
            && ! Gate::forUser($user)->allows('access-admin')
        ) {
            // Compte membre sans rôle d’administration : espace membre par défaut.
            $defaultUrl = route('espace-membre.index');
        }

        return redirect()->intended($defaultUrl);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
