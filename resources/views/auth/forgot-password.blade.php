
<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-semibold text-gray-800">Nie pamiętasz hasła?</h1>
        <p class="mt-1 text-sm text-gray-500">Odzyskaj dostęp do swojego konta.</p>
    </div>

    <div class="mb-4 text-sm text-gray-600 leading-6">
        Nie ma problemu. Podaj adres e-mail użyty podczas rejestracji,
        a wyślemy Ci link umożliwiający ustawienie nowego hasła.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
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

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                Wyślij link do zmiany hasła
            </x-primary-button>
        </div>

        <div class="mt-5 text-center text-sm">
            <a
                href="{{ route('login') }}"
                class="font-medium text-indigo-600 hover:text-indigo-800 transition-colors"
            >
                Wróć do logowania
            </a>
        </div>
    </form>
</x-guest-layout>
