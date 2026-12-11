
<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-semibold text-gray-800">Logowanie</h1>
        <p class="mt-1 text-sm text-gray-500">Zaloguj się, aby kontynuować naukę.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Adres e-mail" />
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

        <div class="mt-4">
            <x-input-label for="password" value="Hasło" />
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

        <div class="mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    name="remember"
                    @checked(old('remember'))
                >
                <span class="ms-2 text-sm text-gray-600">Zapamiętaj mnie</span>
            </label>
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                Zaloguj się
            </x-primary-button>
        </div>

        <div class="mt-5 flex flex-col items-center gap-3 text-sm">
            @if (Route::has('password.request'))
                <a
                    class="text-indigo-600 hover:text-indigo-800 transition-colors"
                    href="{{ route('password.request') }}"
                >
                    Nie pamiętasz hasła?
                </a>
            @endif

            <p class="text-gray-600">
                Nie masz jeszcze konta?
                <a
                    href="{{ route('register') }}"
                    class="font-medium text-indigo-600 hover:text-indigo-800 transition-colors"
                >
                    Zarejestruj się
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
