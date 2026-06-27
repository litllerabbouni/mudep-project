<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold">Connexion à l'espace membre</h1>
        <p class="mt-1 text-sm text-muted">
            Accédez à votre profil, vos cotisations et vos reçus.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        {{-- Anti-robot : honeypot et temps minimum --}}
        <div class="hidden" style="position:absolute;left:-9999px;opacity:0;pointer-events:none" aria-hidden="true">
            <label for="website">Ne pas remplir</label>
            <input type="text" name="{{ \App\Helpers\AntiBot::HONEYPOT_FIELD }}" id="website" tabindex="-1" autocomplete="off">
        </div>
        <input type="hidden" name="{{ \App\Helpers\AntiBot::TIMESTAMP_FIELD }}" value="{{ time() }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me + Links -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-gray-300 text-[#F7941D] shadow-sm focus:ring-[#F7941D]"
                    name="remember"
                >
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a
                    class="text-sm font-medium mudep-link"
                    href="{{ route('password.request') }}"
                >
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="mt-4 flex items-center justify-between">
            <a
                href="{{ route('adhesion.create') }}"
                class="text-sm text-[#7D5A4A] hover:text-[#5C4033] underline mudep-link"
            >
                Pas encore membre ? Demander une adhésion
            </a>

            <x-primary-button class="ml-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
