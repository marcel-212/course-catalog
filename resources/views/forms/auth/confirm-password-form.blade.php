<form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-ui.input-label for="password" value="Hasło" />

            <x-ui.text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autofocus
                autocomplete="current-password"
            />

            <x-ui.input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-ui.primary-button class="w-full justify-center">
                Potwierdź hasło
            </x-ui.primary-button>
        </div>
    </form>