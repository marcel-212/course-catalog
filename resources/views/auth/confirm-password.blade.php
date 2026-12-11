
<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-semibold text-gray-800">Potwierdź hasło</h1>
        <p class="mt-1 text-sm text-gray-500">Wymagane jest dodatkowe potwierdzenie tożsamości.</p>
    </div>

    <div class="mb-4 text-sm text-gray-600 leading-6">
        To jest bezpieczna część platformy. Aby kontynuować,
        wpisz ponownie swoje hasło.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-input-label for="password" value="Hasło" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autofocus
                autocomplete="current-password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                Potwierdź hasło
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
