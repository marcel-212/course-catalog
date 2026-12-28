<form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-ui.primary-button class="w-full justify-center">
                Wyślij ponownie link potwierdzający
            </x-ui.primary-button>
        </form>

<form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf

            <x-ui.button type="submit" variant="ghost" size="sm">
                Wyloguj się
            </x-ui.button>
        </form>
