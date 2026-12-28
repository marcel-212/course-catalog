<form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-ui.input-label for="name" value="Imię i nazwisko" />
            <x-ui.text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
            />
            <x-ui.input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-ui.input-label for="email" value="Adres e-mail" />
            <x-ui.text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
            />
            <x-ui.input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-ui.input-label for="password" value="Hasło" />
            <x-ui.text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />
            <x-ui.input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-ui.input-label for="password_confirmation" value="Powtórz hasło" />
            <x-ui.text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />
            <x-ui.input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-ui.primary-button class="w-full justify-center">
                Utwórz konto
            </x-ui.primary-button>
        </div>

        <div class="mt-5 text-center text-sm text-gray-600">
            Masz już konto?
            <a
                href="{{ route('login') }}"
                class="font-medium text-indigo-600 hover:text-indigo-800 transition-colors"
            >
                Zaloguj się
            </a>
        </div>
    </form>