
<section>
    <header class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900">
            Dane profilu
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Zarządzaj swoimi danymi i adresem e-mail przypisanym do konta.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-ui.input-label for="name" value="Imię i nazwisko" />

            <x-ui.text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
            />

            <x-ui.input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-ui.input-label for="email" value="Adres e-mail" />

            <x-ui.text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            <x-ui.input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3">
                    <p class="text-sm text-amber-800">
                        Twój adres e-mail nie został jeszcze potwierdzony.
                    </p>

                    <x-ui.button
                        type="submit"
                        variant="secondary"
                        size="sm"
                        form="send-verification"
                        class="mt-2"
                    >
                        Wyślij ponownie link potwierdzający
                    </x-ui.button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-green-700">
                            Nowy link potwierdzający został wysłany na Twój adres e-mail.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-1">
            <x-ui.primary-button>
                Zapisz zmiany
            </x-ui.primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600"
                >
                    Zmiany zostały zapisane.
                </p>
            @endif
        </div>
    </form>
</section>
