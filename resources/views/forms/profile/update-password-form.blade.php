
<section>
    <header class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900">
            Zmiana hasła
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Ustaw silne hasło, aby odpowiednio zabezpieczyć swoje konto.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <x-ui.input-label for="update_password_current_password" value="Aktualne hasło" />

            <x-ui.text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="current-password"
            />

            <x-ui.input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-ui.input-label for="update_password_password" value="Nowe hasło" />

            <x-ui.text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
            />

            <x-ui.input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-ui.input-label for="update_password_password_confirmation" value="Powtórz nowe hasło" />

            <x-ui.text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
            />

            <x-ui.input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-1">
            <x-ui.primary-button>
                Zmień hasło
            </x-ui.primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600"
                >
                    Hasło zostało zmienione.
                </p>
            @endif
        </div>
    </form>
</section>
