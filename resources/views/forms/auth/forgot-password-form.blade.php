<form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-ui.input-label for="email" value="Adres e-mail" />

            <x-ui.text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
            />

            <x-ui.input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-ui.primary-button class="w-full justify-center">
                Wyślij link do zmiany hasła
            </x-ui.primary-button>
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